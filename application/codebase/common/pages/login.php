<?php
require_once __DIR__ . "/../bootstrap.php";

if (isset($_SESSION['login']) and isset($_SESSION['pass'])) {
  header("Location: http://skgmc.ru/ufo.php");
}
header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html>

<head>
  <title>СК УГМС</title>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <meta charset="utf-8">


  <style type="text/css">
    .block1 {
      width: 100%;
      height: 600px;
      background: #ccc;
      padding: 0px;

      border: solid 1px green;
      float: center;

    }

    .block2 {
      width: 150px;
      height: 600px;
      align: left;
      background: #FFF;
      padding: 0px;
      padding-left: 0px;

      float: left;
    }
  </style>

</head>

<body style="font-family:Tahoma;">


  <div class="block1" align="center" style="background-color:#206080;">

    <img alt="" src="/data/static/images/logo_ugms.png" height="70px" width="70px" border="0" align="center">
    <br>
    <H3>
      <p style="color:#FFF" ;>Федеральное государственное бюджетное учреждение <br>«Северо-Кавказское управление по гидрометеорологии и мониторингу окружающей среды»</p>
    </H3>



    <pre>
  <form onsubmit='return checkForm(this)' name='form' action='' method="POST">

    <table style="width: 350px; background: rgba(185, 212, 255, 0.27);
font-family: "Lucida Sans Unicode", "Lucida Grande", Sans-Serif;
font-size: 12px;
border-radius: 10px;
border-spacing: 0;
text-align: center">
	<caption style="background: #58a6eb;
    border-top-left-radius: 10px;
    border-top-right-radius: 10px;
    padding: 5px;
    box-shadow: 0 2px  4px 0 rgba(0,0,0,.3);
    color: #0A0A2A;
    text-shadow: 0 2px 6px #A9F5F2;
    font-style: normal;
	font-weight: bold;
    font-size: 16px;
    text-align: center;
    margin: 0;">Введите учетные данные</caption>

	  <tr>
        <td style="text-align: center">LOGIN</td>
        <td>
          <input name="auth_name" type="text" class="simple-input" placeholder="введите логин" autofocus id='release'>
        </td>
      </tr>
      <tr>
        <td style="text-align: center">PASSWORD</td>
        <td>
          <input name="auth_pass" class="simple-input" placeholder="введите пароль" type="password" id='pas'>
        </td>
      </tr>
        </table>
 
	<input id='submit-form' type='submit' class="modern" onclick="validate(this.form)" value="  Войти  " style="color: #58a6eb;
  border-radius: 5px;
  font-weight: bold;
  font-size: 16px;
	border: 3px solid #E7E5DD;
span {
  opacity: 0;
  padding-left: 5px; 
  padding-right: 5px;
  font-weight: bold;
  -webkit-transition: 0.4s ease-in-out;
  -o-transition: 0.4s ease-in-out;
  transition: 0.4s ease-in-out;
}">

   
 


  </form>
  
  </div>
 
					</pre>
  </div>
  </section>
  <script>
    var validated;

    function showError(container, errorMessage) {
      container.className = 'error';
      var msgElem = document.createElement('span');
      msgElem.className = "error-message";
      msgElem.innerHTML = errorMessage;
      container.appendChild(msgElem);
      window.validated = false;
    }

    function resetError(container) {
      container.className = '';
      if (container.lastChild.className == "error-message") {
        container.removeChild(container.lastChild);
      }
    }

    function validate(form) {
      window.validated = true;
      var elems = form.elements;

      resetError(elems.auth_name.parentNode);
      if (!elems.auth_name.value) {
        showError(elems.auth_name.parentNode, 'Не указано имя пользователя');
      }

      resetError(elems.auth_pass.parentNode);
      if (!elems.auth_pass.value) {
        showError(elems.auth_pass.parentNode, 'Не указан пароль');
      }


      if (window.validated) {
        document.forms.form.submit('/common/pages/login.php');
      }
    }
  </script>

  <?php
  //если логин и пароль введены,то обрабатываем их, чтобы теги и скрипты не работали
  if (isset($_POST['auth_name']) and isset($_POST['auth_pass'])) {
    //подключаемся к БД
    require_once __DIR__ . "/../legacy_database.php";

    $name = strip_tags($_POST['auth_name']);
    $name = mysql_real_escape_string($name);
    $name = stripslashes($name);
    $name = htmlspecialchars($name);
    $pass = strip_tags($_POST['auth_pass']);
    $pass = mysql_real_escape_string($pass);
    $pass = stripslashes($pass);
    $pass = htmlspecialchars($pass);
    //удаляем лишние пробелы
    $name = trim($name);
    $pass = trim($pass);



    $result = mysql_query("SELECT * FROM users WHERE login='$name'"); //извлекаем из базы все данные о пользователе с введенным логином
    $myrow = mysql_fetch_array($result);
    if (empty($myrow['id'])) {
      //если пользователя с введенным логином не существует
      exit("Введённый вами логин или пароль неверный.<p>&nbsp;</p><p>&nbsp;</p>");
    } else {
      //если существует, то сверяем пароли
      if ($myrow['passwd'] == $pass) {
        //если пароли совпадают, то запускаем пользователю сессию! 
        $_SESSION['login'] = $myrow['login'];
        $_SESSION['id'] = $myrow['id'];
        $_SESSION['access'] = $myrow['access'];
        //		if (($myrow['access']!=="agro") or ($myrow['access']!=="regions") or ($myrow['access']!=="rivers") or ($myrow['access']!=="sea") or ($myrow['access']!=="envwaste")){
        if (($myrow['access'] !== "agro") and ($myrow['access'] !== "regions") and ($myrow['access'] !== "rivers") and ($myrow['access'] !== "sea") and ($myrow['access'] !== "envwaste") and ($myrow['access'] !== "synop")) {
          echo "<meta http-equiv='refresh' content='1;URL=/digest/pages/publication.php'>Вы успешно вошли в систему <p>&nbsp;</p>";
        }
        if (($myrow['access'] == "agro") or ($myrow['access'] == "regions") or ($myrow['access'] == "rivers") or ($myrow['access'] == "sea") or ($myrow['access'] == "envwaste") or ($myrow['access'] == "synop")) {
          echo "<meta http-equiv='refresh' content='1;URL=/digest/pages/ufo_sections.php'>Вы успешно вошли в систему <p>&nbsp;</p>";
        }
        if ($myrow['access'] == "root") {
          echo "<meta http-equiv='refresh' content='1;URL=/common/pages/activity_log.php'>Вы успешно вошли в систему <p>&nbsp;</p>";
        }
        $ip = $_SERVER['REMOTE_ADDR'];
        $data_log = (new DateTime('now', new DateTimeZone(appConfig('timezones', 'local'))))->format('Y-m-d\TH:i:sP');
        $res_text = "Выполнен вход под учетной записью " . $myrow['login'];
        $result_log = "INSERT INTO  `log` (id_warning,  text, user, ip, data) VALUES ('1111','$res_text', '{$_SESSION['login']}', '$ip', '$data_log')";
        mysql_query($result_log);
      } else {
        //если пароли не сошлись
        exit("<p> Введённый вами логин или пароль неверный</p><a href='/common/pages/login.php'>Назад</a>
	  <p>&nbsp;</p>

<p>&nbsp;</p>");
      }
    }
  }
  //  }  
  ?>

  <script type="text/javascript">
    function checkForm(form) {
      var rel = document.getElementById('release').value;
      var pas = document.getElementById('pas').value;
      if (rel == '' || pas == '') {

        // document.getElementById('err_release').innerHTML='Поле заполняется в формате "00-ю или 00-ск';

        window.scrollTo(0, 0);
        window.alert("Необходимо заполнить все поля");
        release.focus();
        //	 document.getElementById("input").focus();

        return false;
      };
      return true;
    };
  </script>

</body>

</html>
