<?php
require_once __DIR__ . "/../../common/bootstrap.php";


if (!isset($_SESSION['login'])) {
    header('Location: /common/pages/login.php');
    exit;
}

$aspd_api_url = appConfig('aspd', 'api_url');

header('Content-type: text/html; charset=utf-8');
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>АСПД — метеорологические сообщения</title>
    <link rel="stylesheet" href="/data/static/styles/style.css" type="text/css">
    <link rel="stylesheet" href="/data/static/styles/aspd.css">
</head>
<body class="app-shell ui-page aspd-page" style="font-family:Tahoma;">

    <?php require __DIR__ . "/../../common/templates/header.php"; ?>

    <main id="content">
    <div class="aspd-heading"><div class="page-heading"><p class="page-heading__eyebrow">Бюллетени</p><h1>АСПД</h1><p>Поиск сообщений и сборка текста из выбранных строк.</p></div>
    <div class="connection-status" aria-label="Состояние подключений"><span id="ws-status" class="status-badge" aria-live="polite">Поток: недоступен</span><span id="health-status" class="status-badge" aria-live="polite">API: проверка…</span></div></div>
    <div class="main-container">
        <section class="workspace-panel" aria-labelledby="notebook-title">
            <div class="panel-heading"><h2 id="notebook-title">Блокнот</h2><p>Добавляйте строки кнопкой «+» в сообщении.</p></div>
            <label class="visually-hidden" for="target-editor">Текст блокнота</label><textarea id="target-editor" placeholder="Здесь появятся выбранные строки…"></textarea>
            <div class="workspace-actions"><button class="ui-button" onclick="clearEditor()">Очистить</button><button class="ui-button ui-button--primary" onclick="copyEditorText()">Копировать</button></div>
        </section>
        <section class="navigation-panel" aria-labelledby="messages-title">
            <div class="panel-heading"><h2 id="messages-title">Сообщения</h2><p>Выберите период или найдите нужный текст.</p></div>
            <div class="search-filter-box">
                <div class="date-row"><label>С<input type="date" id="start-date"></label><label>По<input type="date" id="end-date"></label><button class="ui-button" onclick="loadDocuments()">Выбрать</button></div>
                <div class="search-row"><label class="visually-hidden" for="search-query">Поиск сообщений</label><input type="text" id="search-query" placeholder="Поиск по тексту…"><button class="ui-button" onclick="searchDocuments()">Найти</button></div>
            </div>
            <div class="list-container" id="msg-list" aria-label="Найденные сообщения"></div>
        </section>
        <section class="viewer-panel" aria-labelledby="viewer-title">
            <div class="panel-heading"><h2 id="viewer-title">Просмотр сообщения</h2><p>Реквизиты, текст и подпись.</p></div>
            <div class="viewer-toolbar"><div class="nav-buttons"><button class="ui-button" onclick="navigateMessage(-1)" title="Предыдущее сообщение" aria-label="Предыдущее сообщение">↑</button><button class="ui-button" onclick="navigateMessage(1)" title="Следующее сообщение" aria-label="Следующее сообщение">↓</button></div><label class="mode-toggle"><input type="checkbox" id="mode-switch" onchange="toggleViewMode()"> Нормализованный вид</label></div>
            <div class="viewer-content" id="viewer-content"><p class="aspd-empty">Выберите сообщение из списка.</p></div>
        </section>
    </div>
    </main>

    <script>
        const API_BASE = <?php echo json_encode($aspd_api_url, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT); ?>;
        const WS_BASE = API_BASE.replace(/^http/i, 'ws');

        let documents = [];
        let activeIndex = -1;
        let viewMode = 'raw'; 

        // Initialization
        document.addEventListener('DOMContentLoaded', () => {
            initDates();
            checkHealth();
            loadDocuments();
            initWebSocket();
            setupKeyboardNavigation();
        });

        function initDates() {
            const today = new Date();

            const formatDate = (date) => {
                const year = date.getFullYear();
                const month = String(date.getMonth() + 1).padStart(2, '0');
                const day = String(date.getDate()).padStart(2, '0');
                return `${year}-${month}-${day}`;
            };

            const currentDate = formatDate(today);

            document.getElementById('start-date').value = currentDate;
            document.getElementById('end-date').value = currentDate;
        }

        function triggerDatePicker(id) {
            const input = document.getElementById(id);
            if (typeof input.showPicker === 'function') {
                input.showPicker(); // Modern native calendar dropdown call
            } else {
                input.focus();
            }
        }

        async function checkHealth() {
            const badge = document.getElementById('health-status');
            if (!badge) {return;}
            try {
                const response = await fetch(`${API_BASE}/health`);
                const data = await response.json();
                if(data.status === 'alive') {
                    badge.textContent = 'API: работает';
                    badge.className = 'status-badge alive';
                } else {
                    badge.textContent = 'API: статус неизвестен';
                    badge.className = 'status-badge';
                }
            } catch (e) {
                badge.textContent = 'API: недоступен';
                badge.className = 'status-badge';
                console.error("API: проверка состояния не выполнена.", e);
            }
        }

        // Fetch primary listing
        async function loadDocuments() {
            const startDateRaw = document.getElementById('start-date').value;
            const endDateRaw = document.getElementById('end-date').value;

            // Превращаем даты в формат ISO (добавляем время)
            const startDate = startDateRaw ? `${startDateRaw}T00:00:00` : '';
            const endDate = endDateRaw ? `${endDateRaw}T23:59:59` : '';

            const listContainer = document.getElementById('msg-list');
            listContainer.innerHTML = '<p style="padding:15px; color:var(--text-muted)">Загрузка сообщений…</p>';

            try {
                // Добавляем параметры запроса
                const url = `${API_BASE}/documents?start_date=${encodeURIComponent(startDate)}&end_date=${encodeURIComponent(endDate)}&limit=100&offset=0`;
                const response = await fetch(url);

                if (!response.ok) throw new Error(`HTTP error! status: ${response.status}`);

                documents = await response.json();
                renderList();
                if(documents.length > 0) {
                    selectDocument(0);
                } else {
                    clearViewer();
                }
            } catch (error) {
                console.error("Failed to fetch documents", error);
                listContainer.innerHTML = '<p style="padding:15px; color:var(--danger-color)">Сервис АСПД временно недоступен. Попробуйте обновить список позже.</p>';
            }
        }

        async function searchDocuments() {
            const queryValue = document.getElementById('search-query').value.trim();
            if(!queryValue) {
                loadDocuments();
                return;
            }
            const listContainer = document.getElementById('msg-list');
            listContainer.innerHTML = '<p style="padding:15px; color:var(--text-muted)">Поиск…</p>';

            try {
                const response = await fetch(`${API_BASE}/documents/search?query=${encodeURIComponent(queryValue)}&limit=100`);
                documents = await response.json();
                renderList();
                if(documents.length > 0) {
                    selectDocument(0);
                } else {
                    clearViewer();
                }
            } catch (error) {
                console.error("Search request failed", error);
                listContainer.innerHTML = `<p style="padding:15px; color:var(--danger-color)">Поиск временно недоступен. Попробуйте позже.</p>`;
            }
        }

        // Dynamic Web Socket initialization
        function initWebSocket() {
            const badge = document.getElementById('ws-status');

            try {
                const ws = new WebSocket(`${WS_BASE}/meteograms/stream`);

                ws.onopen = () => {
                    if (badge) {
                        badge.textContent = 'Поток: подключён';
                        badge.className = 'status-badge alive';
                    }
                };

                ws.onmessage = (event) => {
                    try {
                        const newMeteogram = JSON.parse(event.data);
                        documents.unshift(newMeteogram);
                        renderList();
                    } catch(e) {
                        console.error("Поток: ошибка разбора сообщения.", e);
                    }
                };

                ws.onclose = () => {
                    if (badge) {
                        badge.textContent = 'Поток: отключён';
                        badge.className = 'status-badge';
                    }

                    setTimeout(initWebSocket, 5000);
                };

                ws.onerror = () => {
                    if (badge) {
                        badge.textContent = 'Поток: ошибка';
                        badge.className = 'status-badge';
                    }
                };

            } catch(e) {
                console.error("Поток: ошибка инициализации.", e);
            }
        }

        function renderList() {
            const listContainer = document.getElementById('msg-list');
            listContainer.innerHTML = '';

            if(!Array.isArray(documents) || documents.length === 0) {
                listContainer.innerHTML = '<p style="padding:15px; color:var(--text-muted)">Сообщения за выбранный период не найдены.</p>';
                return;
            }

            documents.forEach((doc, idx) => {
                const item = document.createElement('button');
                item.type = 'button';
                item.setAttribute('aria-pressed', idx === activeIndex ? 'true' : 'false');
                item.className = `msg-item ${idx === activeIndex ? 'active' : ''}`;
                item.onclick = () => selectDocument(idx);

                const time = doc.transport_received_at
                    ? new Date(doc.transport_received_at).toLocaleString('ru-RU')
                    : 'N/A';

                const signature = doc.payload?.signature || 'Без подписи';
                const index = doc.payload?.index || '—';

                item.innerHTML = `
                    <div class="msg-item-meta">
                        <span>Индекс: ${index}</span>
                        <span>${time}</span>
                    </div>
                    <div style="font-weight: 500; font-size: 13px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;">
                        ${signature}
                    </div>
                `;
                listContainer.appendChild(item);
            });
        }

        function selectDocument(index) {
            if (index < 0 || index >= documents.length) return;
            activeIndex = index;

            // Highlight list node item state
            const items = document.querySelectorAll('.msg-item');
            items.forEach((item, idx) => {
                if(idx === index) item.classList.add('active');
                else item.classList.remove('active');
                item.setAttribute('aria-pressed', idx === index ? 'true' : 'false');
            });

            renderActiveDocument();
        }

        function renderActiveDocument() {
            const doc = documents[activeIndex];
            const container = document.getElementById('viewer-content');
            if(!doc) return;

            const payload = doc.payload || {};
            const normalized = doc.normalized || {};

            // Conditionally route rendering parameters via state flag
            const activeBody = viewMode === 'normalized' ? (normalized.body || payload.body || []) : (payload.body || []);
            const activeSignature = viewMode === 'normalized' ? (normalized.signature || payload.signature || '') : (payload.signature || '');

            const receivedAt = doc.transport_received_at
                ? new Date(doc.transport_received_at).toLocaleDateString('ru-RU') + ' ' +
                new Date(doc.transport_received_at).toLocaleTimeString('ru-RU')
                : '—';

            let htmlContent = `
                <h4 style="margin-bottom:10px;">Метаданные:</h4>
                <div class="meta-grid">
                    <div class="meta-label">Индекс:</div><div>${payload.index || '—'}</div>
                    <div class="meta-label">Заголовок:</div><div>${payload.header || '—'}</div>
                    <div class="meta-label">Маршрут:</div><div>${payload.routing || '—'}</div>
                    <div class="meta-label">Получено:</div><div>${receivedAt}</div>
                </div>
                <hr style="border: 0; border-top: 1px solid var(--border-color); margin: 15px 0;">
                <h4 style="margin-bottom:10px;">Строки сообщения:</h4>
                <div class="body-section">
            `;

            activeBody.forEach((line) => {
                // Escaping strings safely
                const safeLine = line.replace(/'/g, "\\'").replace(/"/g, '&quot;');
                htmlContent += `
                    <div class="body-row">
                        <button class="append-btn" onclick="appendLine('${safeLine}')" title="Добавить строку в блокнот" aria-label="Добавить строку в блокнот">+</button>
                        <div class="body-text">${line}</div>
                    </div>
                `;
            });

            htmlContent += `
                </div>
                <div style="margin-top: 20px; padding-top:10px; border-top: 1px dashed var(--border-color)">
                    <strong>Подпись:</strong> <span class="body-text">${activeSignature}</span>
                </div>
            `;

            container.innerHTML = htmlContent;
        }

        function clearViewer() {
            activeIndex = -1;
            document.getElementById('viewer-content').innerHTML = `
                <p style="color: var(--text-muted); text-align: center; margin-top: 50px;">Выберите сообщение из списка.</p>
            `;
        }

        // Actions
        function appendLine(text) {
            const editor = document.getElementById('target-editor');
            if (editor.value) {
                editor.value += '\n' + text;
            } else {
                editor.value = text;
            }
        }

        function toggleViewMode() {
            const checkbox = document.getElementById('mode-switch');
            viewMode = checkbox.checked ? 'normalized' : 'raw';
            if (activeIndex !== -1) {
                renderActiveDocument();
            }
        }

        function navigateMessage(direction) {
            const targetIndex = activeIndex + direction;
            if(targetIndex >= 0 && targetIndex < documents.length) {
                selectDocument(targetIndex);
                // Keep selected list item scrolled into visible viewport area
                const activeItem = document.querySelector('.msg-item.active');
                if(activeItem) activeItem.scrollIntoView({ block: 'nearest' });
            }
        }

        function setupKeyboardNavigation() {
            document.addEventListener('keydown', (e) => {
                // Intercept key down event if focused element is not interactive
                if (document.activeElement.tagName === 'TEXTAREA' || document.activeElement.tagName === 'INPUT') {
                    return; 
                }
                if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    navigateMessage(-1);
                } else if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    navigateMessage(1);
                }
            });
        }

        function clearEditor() {
            document.getElementById('target-editor').value = '';
        }

        function copyEditorText() {
            const textarea = document.getElementById('target-editor');
            textarea.select();
            document.execCommand('copy');
        }
    </script>
</body>
</html>

