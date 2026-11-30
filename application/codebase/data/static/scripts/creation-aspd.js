(() => {
    const panel = document.querySelector('.creation-aspd');
    const editor = document.getElementById('textareaid');
    if (!panel || !editor) return;

    const period = panel.querySelector('[data-aspd-period]');
    const search = panel.querySelector('[data-aspd-search]');
    const list = panel.querySelector('.creation-aspd-list');
    const status = panel.querySelector('[data-aspd-status]');
    const update = panel.querySelector('[data-aspd-update]');
    const draftStatus = panel.querySelector('[data-aspd-draft-status]');
    const messageTemplate = document.getElementById('creation-aspd-message');
    const lineTemplate = document.getElementById('creation-aspd-line');
    const api = panel.dataset.apiUrl;
    const limit = 100;
    let request;
    let lastQuery;

    function loadPeriod() {
        const start = period.elements.start_date.value;
        const end = period.elements.end_date.value;
        if (start > end) {
            status.textContent = 'Дата начала периода должна быть не позже даты окончания.';
            return;
        }
        const first = new Date(start + 'T00:00:00');
        const afterLast = new Date(end + 'T00:00:00');
        afterLast.setDate(afterLast.getDate() + 1);
        load('/documents', {
            start_date: first.toISOString(),
            end_date: new Date(afterLast.getTime() - 1).toISOString(),
            limit,
            offset: 0
        });
    }

    async function load(path, parameters) {
        lastQuery = [path, parameters];
        if (request) request.abort();
        const current = new AbortController();
        request = current;
        const timeout = setTimeout(() => current.abort(), 10000);
        update.hidden = true;
        list.replaceChildren();
        list.setAttribute('aria-busy', 'true');
        status.textContent = 'Загрузка сообщений…';

        try {
            const response = await fetch(api + path + '?' + new URLSearchParams(parameters), {
                signal: current.signal
            });
            if (!response.ok) throw new Error('HTTP ' + response.status);
            const messages = await response.json();
            if (!Array.isArray(messages)) throw new Error('Unexpected ASPD response');
            if (request !== current) return;

            renderMessages(messages);
            status.textContent = messages.length
                ? (messages.length === limit
                    ? 'Показано ' + limit + ' сообщений. Уточните период или запрос.'
                    : 'Сообщений: ' + messages.length)
                : 'Сообщения не найдены.';
        } catch (error) {
            if (request === current) {
                status.textContent = 'АСПД недоступна. Повторите запрос, когда связь восстановится.';
            }
        } finally {
            clearTimeout(timeout);
            if (request === current) {
                request = null;
                list.removeAttribute('aria-busy');
            }
        }
    }

    function addLine(line, index) {
        const separator = editor.value && !editor.value.endsWith('\n') ? '\n' : '';
        editor.value += separator + line;
        editor.dispatchEvent(new Event('input', { bubbles: true }));
        draftStatus.textContent = 'Строка ' + (index + 1) + ' добавлена в черновик.';
    }

    function renderLines(container, lines) {
        container.replaceChildren();
        const textLines = Array.isArray(lines) ? lines.filter(line => typeof line === 'string') : [];
        if (!textLines.length) {
            container.textContent = 'В сообщении нет строк для добавления.';
        }
        textLines.forEach((line, index) => {
            const row = lineTemplate.content.firstElementChild.cloneNode(true);
            const button = row.querySelector('button');
            button.setAttribute('aria-label', 'Добавить строку ' + (index + 1) + ' в черновик');
            button.addEventListener('click', () => addLine(line, index));
            row.querySelector('span').textContent = line;
            container.appendChild(row);
        });
    }

    function renderMessages(messages) {
        const cards = messages.map((message, index) => {
            const card = messageTemplate.content.firstElementChild.cloneNode(true);
            const payload = message && message.payload || {};
            const normalized = message && message.normalized || {};
            const received = message && message.transport_received_at
                ? new Date(message.transport_received_at) : null;
            const view = card.querySelector('[data-aspd-normalized]');
            const lines = card.querySelector('[data-aspd-lines]');
            const signature = card.querySelector('[data-aspd-signature]');
            const prev = card.querySelector('[data-aspd-prev]');
            const next = card.querySelector('[data-aspd-next]');

            card.querySelector('[data-aspd-index]').textContent = 'Индекс ' + (payload.index || '—');
            card.querySelector('[data-aspd-time]').textContent = received && !isNaN(received.getTime())
                ? received.toLocaleString('ru-RU') : '—';
            card.querySelector('[data-aspd-sender]').textContent = payload.signature || 'Без подписи';
            card.querySelector('[data-aspd-header]').textContent = payload.header || '—';
            card.querySelector('[data-aspd-routing]').textContent = payload.routing || '—';

            function renderBody() {
                renderLines(lines, view.checked && Array.isArray(normalized.body) ? normalized.body : payload.body);
                signature.textContent = (view.checked && normalized.signature) || payload.signature || '—';
            }

            view.addEventListener('change', renderBody);
            prev.disabled = index === 0;
            next.disabled = index === messages.length - 1;
            prev.addEventListener('click', () => openCard(cards[index - 1]));
            next.addEventListener('click', () => openCard(cards[index + 1]));
            card.addEventListener('toggle', () => {
                if (card.open && !lines.hasChildNodes()) renderBody();
            });
            return card;
        });
        list.replaceChildren(...cards);
    }

    function openCard(card) {
        if (!card) return;
        card.open = true;
        card.querySelector('summary').focus({ preventScroll: true });
        card.scrollIntoView({ block: 'nearest' });
    }

    function watchUpdates() {
        if (!/^https?:\/\//i.test(api)) return;
        const socket = new WebSocket(api.replace(/^http/i, 'ws') + '/meteograms/stream');
        socket.addEventListener('message', event => {
            try {
                const change = JSON.parse(event.data);
                if (change && change.event === 'database_updated') update.hidden = false;
            } catch (error) {
                // Ручная загрузка работает независимо от потока.
            }
        });
        window.addEventListener('pagehide', () => socket.close(), { once: true });
    }

    const now = new Date();
    const today = new Date(now.getTime() - now.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
    period.elements.start_date.value = today;
    period.elements.end_date.value = today;
    period.addEventListener('submit', event => {
        event.preventDefault();
        loadPeriod();
    });
    search.addEventListener('submit', event => {
        event.preventDefault();
        const query = search.elements.query.value.trim();
        if (query.length >= 3) {
            load('/documents/search', { query, limit });
        } else if (query) {
            status.textContent = 'Введите не менее трёх символов для поиска.';
        } else if (period.reportValidity()) {
            loadPeriod();
        }
    });
    update.querySelector('button').addEventListener('click', () => load(...lastQuery));
    loadPeriod();
    watchUpdates();
})();
