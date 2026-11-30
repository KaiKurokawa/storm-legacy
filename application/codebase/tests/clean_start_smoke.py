#!/usr/bin/env python3
"""Проверка чистого старта на отдельных томах, без рабочих данных Docker."""

import argparse
import http.cookiejar
import json
from pathlib import Path
import shutil
import subprocess
import tempfile
import urllib.error
import urllib.request


def run(args, text=None, check=True):
    return subprocess.run(
        args, input=text, text=True, capture_output=True, check=check
    )


def inspect(name):
    return json.loads(run(["docker", "inspect", name]).stdout)[0]


def endpoint(name):
    port = inspect(name)["NetworkSettings"]["Ports"]["80/tcp"][0]["HostPort"]
    return "http://127.0.0.1:" + port


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--keep", action="store_true", help="Оставить тестовое окружение")
    options = parser.parse_args()
    repo = Path(__file__).resolve().parents[3]
    root = Path(tempfile.mkdtemp(prefix="storm-clean-start-"))
    project = "storm-clean-" + root.name.rsplit("-", 1)[-1]
    image = "storm-legacy/application/php:5.6-apache"
    compose = None
    extra_volumes = []
    print("Изолированный проект:", project, "каталог:", root, flush=True)
    try:
        # Получаем состав чистой копии, включая ещё не закоммиченные правки.
        files = run([
            "git", "-C", str(repo), "ls-files", "--cached", "--others",
            "--exclude-standard", "-z",
        ]).stdout.split("\0")
        for name in filter(None, files):
            source = repo / name
            if not source.is_file():
                continue
            target = root / name
            target.parent.mkdir(parents=True, exist_ok=True)
            shutil.copyfile(source, target)
            target.chmod(0o600 if name == ".env" else 0o644)
        original = [
            "docker", "compose", "--project-directory", str(root),
            "-p", project, "-f", str(root / "compose.yaml"),
        ]
        config = json.loads(run(original + ["config", "--format", "json"]).stdout)
        config["services"] = {
            key: value for key, value in config["services"].items()
            if key in ("database", "application", "file-browser")
        }
        archive = root / "application/data/artifacts"
        archive.mkdir(parents=True, exist_ok=True)
        for name, service in config["services"].items():
            service["restart"] = "no"
            service.pop("labels", None)
            service["ports"] = [] if name == "database" else [{
                "target": 80, "published": "0", "host_ip": "127.0.0.1",
                "protocol": "tcp",
            }]
            for volume in service["volumes"]:
                if volume["target"] in (
                    "/var/www/html/data/artifacts", "/srv/meteo-documents"
                ):
                    volume["source"] = str(archive)
        # Ни один внешний архив, общий том или порт проекта не используется.
        config["volumes"] = {
            key: {"name": project + "_" + key} for key in config["volumes"]
        }
        config["networks"]["proxy"] = {
            "driver": "bridge", "name": project + "-proxy"
        }
        config["services"]["application"]["environment"].update({
            "APPLICATION__STORAGE__ARTIFACTS__PATH": "/var/www/html/data/artifacts/",
            "APPLICATION__SESSION__STORAGE_PATH": "/var/www/html/data/runtime/sessions",
        })
        initial_sessions = root / "application/data/backups/runtime-before-volume/sessions"
        initial_sessions.mkdir(parents=True, exist_ok=True)
        migrated_session = initial_sessions / "sess_migrated"
        migrated_session.write_text('probe|s:9:"preserved";')
        migrated_session.chmod(0o600)
        path = root / "test-compose.json"
        path.write_text(json.dumps(config))
        path.chmod(0o600)
        compose = ["docker", "compose", "-p", project, "-f", str(path)]
        subprocess.run(compose + [
            "up", "-d", "--no-build", "--pull", "never", "--wait",
            "--wait-timeout", "900",
        ], check=True)
        app = project + "-application-1"
        browser = project + "-file-browser-1"
        database = project + "-database-1"

        def php(code):
            return run(["docker", "exec", "-i", "--user", "www-data", app, "php"],
                       "<?php\n" + code)

        def sql(query):
            return run([
                "docker", "exec", "-i", database, "sh", "-c",
                'MYSQL_PWD="$MYSQL_PASSWORD" mysql --batch --skip-column-names '
                '-u "$MYSQL_USER" "$MYSQL_DATABASE"',
            ], query).stdout.strip()

        def health():
            return run([
                "docker", "exec", database, "bash",
                "/usr/local/bin/storm-db-healthcheck",
            ], check=False).returncode

        php('session_save_path("/var/www/html/data/runtime/sessions");'
            'session_id("migrated");session_start();'
            'if($_SESSION["probe"]!=="preserved")exit(1);session_write_close();')
        assert migrated_session.read_text() == 'probe|s:9:"preserved";'
        cookies = http.cookiejar.CookieJar()
        opener = urllib.request.build_opener(urllib.request.HTTPCookieProcessor(cookies))
        body = opener.open(endpoint(app) + "/common/pages/login.php").read()
        assert b"Warning:" not in body
        sid = next(cookie.value for cookie in cookies if cookie.name == "PHPSESSID")
        php('session_save_path("/var/www/html/data/runtime/sessions");'
            'session_id(' + json.dumps(sid) + '); session_start();'
            '$_SESSION=array("id"=>1,"login"=>"__clean_start_test","access"=>"root");'
            'session_write_close();')
        assert opener.open(endpoint(app) + "/digest/pages/ufo.php").status == 200

        def expect_session_error():
            try:
                opener.open(endpoint(app) + "/common/pages/login.php")
            except urllib.error.HTTPError as error:
                assert error.code == 503 and b"Warning:" not in error.read()
            else:
                raise AssertionError("Ожидался HTTP 503 для недоступной сессии")

        session_dir = "/var/www/html/data/runtime/sessions"
        run(["docker", "exec", app, "chmod", "000", session_dir])
        try:
            expect_session_error()
        finally:
            run(["docker", "exec", app, "chmod", "0700", session_dir])
        session_file = session_dir + "/sess_" + sid
        run(["docker", "exec", app, "chown", "0:0", session_file])
        try:
            expect_session_error()
        finally:
            run(["docker", "exec", app, "chown", "33:33", session_file])

        php('mkdir("/var/www/html/data/artifacts/digest/2030/01/01",0775,true);'
            'file_put_contents("/var/www/html/data/artifacts/digest/2030/01/01/test.rtf",'
            '"{\\\\rtf1 persistent}");')

        def browser_listing():
            token = urllib.request.urlopen(urllib.request.Request(
                endpoint(browser) + "/api/login", data=b"{}",
                headers={"Content-Type": "application/json"},
            )).read().decode().strip()
            request = urllib.request.Request(
                endpoint(browser) + "/api/resources/meteo-documents/digest/2030/01/01/",
                headers={"X-Auth": token},
            )
            return json.load(urllib.request.urlopen(request))["items"]

        assert any(item["name"] == "test.rtf" for item in browser_listing())
        run(["docker", "exec", "--user", "33:33", browser, "sh", "-c",
             "printf browser > /srv/meteo-documents/from-browser.txt"])
        php('if(file_get_contents("/var/www/html/data/artifacts/from-browser.txt")'
            '!=="browser")exit(1);')
        saved = sql("SELECT HEX(data_json) FROM bulletin_buffer WHERE buffer_key='ufotest';")
        try:
            sql("UPDATE bulletin_buffer SET data_json='invalid' WHERE buffer_key='ufotest';")
            assert health() != 0
        finally:
            sql("UPDATE bulletin_buffer SET data_json=UNHEX('" + saved
                + "') WHERE buffer_key='ufotest';")
        assert health() == 0
        run(compose + ["up", "-d", "--no-deps", "--force-recreate", "--wait",
                       "--wait-timeout", "90", "database"])
        assert health() == 0
        database_log = run(compose + ["logs", "--no-color", "database"]).stdout
        assert "running /docker-entrypoint-initdb.d/" not in database_log
        run(compose + ["up", "-d", "--no-deps", "--force-recreate", "--wait",
                       "--wait-timeout", "90", "application", "file-browser"])
        assert opener.open(endpoint(app) + "/digest/pages/ufo.php").status == 200
        assert any(item["name"] == "test.rtf" for item in browser_listing())

        # Миграция старой базы Filebrowser проверяется на новом пустом томе.
        old_volume = next(mount["Name"] for mount in inspect(browser)["Mounts"]
                          if mount["Destination"] == "/database")
        extra_volumes.append(old_volume)
        run(compose + ["stop", "file-browser"])
        legacy = root / "file_browser/data/backups/runtime-before-volume"
        legacy.mkdir(parents=True, exist_ok=True)
        run(["docker", "run", "--rm", "--network", "none", "--user", "0",
             "--entrypoint", "sh", "--mount",
             "type=volume,src=" + old_volume + ",dst=/state,readonly",
             "--mount", "type=bind,src=" + str(legacy) + ",dst=/legacy", image,
             "-c", "cp /state/filebrowser.db /state/settings.json /legacy/"])
        runtime_key = next(key for key, value in config["volumes"].items()
                           if value["name"] == old_volume)
        config["volumes"][runtime_key]["name"] = project + "_migration-runtime"
        path.write_text(json.dumps(config))
        run(compose + ["up", "-d", "--no-deps", "--force-recreate", "--wait",
                       "--wait-timeout", "90", "file-browser"])
        assert any(item["name"] == "test.rtf" for item in browser_listing())
        logs = run(compose + ["logs", "--no-color", "file-browser"]).stdout
        assert "существующая база перенесена" in logs
        print("Чистый старт, сессии, HTTP 503, архив, готовность БД, повторный "
              "запуск и перенос Filebrowser: OK", flush=True)
    finally:
        if options.keep:
            print("Окружение оставлено:", root, flush=True)
        else:
            if compose:
                # Удаляются только тома изолированного тестового проекта.
                stopped = run(compose + ["down", "--volumes"], check=False)
                if stopped.returncode != 0:
                    raise RuntimeError("Тестовое окружение оставлено: " + str(root))
            for volume in extra_volumes:
                run(["docker", "volume", "rm", volume], check=False)
            run(["docker", "run", "--rm", "--network", "none", "--user", "0",
                 "--entrypoint", "sh", "--mount",
                 "type=bind,src=" + str(root) + ",dst=/test", image, "-c",
                 "find /test -mindepth 1 -maxdepth 1 -exec rm -rf -- {} +"])
            root.rmdir()


if __name__ == "__main__":
    main()
