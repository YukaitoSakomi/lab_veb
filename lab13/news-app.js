const form = document.querySelector('#news-form');
const list = document.querySelector('#news-list');
const message = document.querySelector('#message');
const reload = document.querySelector('#reload');
const countEl = document.querySelector('#count');
const searchEl = document.querySelector('#search');
const formSubmit = document.querySelector('#form-submit');
const cancelEdit = document.querySelector('#cancel-edit');
const editIdField = document.querySelector('#edit-id');

let allNews = [];
let news = [];
let editingId = null;
let busy = false;
let csrfToken = '';

function setBusy(value) {
    busy = value;
    document.querySelectorAll('button').forEach(button => {
        button.disabled = value;
    });
    form.querySelectorAll('input, textarea').forEach(field => {
        field.disabled = value;
    });
    list.setAttribute('aria-busy', String(value));
}

async function request(payload) {
    const options = payload === undefined ? {} : {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-Token': csrfToken
        },
        body: JSON.stringify(payload)
    };
    let response;
    try {
        response = await fetch('api-news.php', options);
    } catch {
        throw new Error('Нет связи с сервером. Перед повтором обновите список.');
    }
    let data;
    try {
        data = await response.json();
    } catch {
        throw new Error('Сервер вернул не JSON. Проверьте ответ во вкладке Network.');
    }
    if (!response.ok) {
        throw new Error(data.error || `Ошибка HTTP ${response.status}`);
    }
    return data;
}

async function run(task) {
    if (busy) return;
    setBusy(true);
    message.textContent = 'Выполняется запрос…';
    try {
        await task();
    } catch (error) {
        message.textContent = error.message;
    } finally {
        setBusy(false);
    }
}

function resetForm() {
    editingId = null;
    editIdField.value = '';
    form.reset();
    formSubmit.textContent = 'Добавить';
    cancelEdit.style.display = 'none';
}

function render() {
    list.replaceChildren();
    countEl.textContent = 'Отображено: ' + news.length + ' новостей';
    if (news.length === 0) {
        const empty = document.createElement('li');
        empty.textContent = 'Новостей пока нет.';
        list.append(empty);
        return;
    }
    for (const item of news) {
        const li = document.createElement('li');
        const title = document.createElement('strong');
        const content = document.createElement('p');
        const editBtn = document.createElement('button');
        const deleteBtn = document.createElement('button');
        title.textContent = item.title;
        content.textContent = item.content;
        editBtn.type = 'button';
        editBtn.textContent = 'Редактировать';
        editBtn.disabled = busy;
        deleteBtn.type = 'button';
        deleteBtn.textContent = 'Удалить';
        deleteBtn.disabled = busy;

        editBtn.addEventListener('click', () => {
            if (busy) return;
            editIdField.value = item.id;
            form.querySelector('input[name="title"]').value = item.title;
            form.querySelector('textarea[name="content"]').value = item.content;
            editingId = item.id;
            formSubmit.textContent = 'Сохранить изменения';
            cancelEdit.style.display = 'inline-block';
            message.textContent = 'Редактируем новость #' + item.id;
        });

        deleteBtn.addEventListener('click', () => {
            if (busy || !confirm('Удалить эту новость?')) return;
            run(async () => {
                const data = await request({ action: 'delete', id: item.id });
                allNews = allNews.filter(row => String(row.id) !== String(data.deleted));
                applyFilter();
                message.textContent = 'Новость удалена.';
            });
        });

        li.append(title, content, editBtn, deleteBtn);
        list.append(li);
    }
}

function applyFilter() {
    const q = searchEl.value.toLowerCase().trim();
    if (q === '') {
        news = [...allNews];
    } else {
        news = allNews.filter(item => String(item.title).toLowerCase().includes(q));
    }
    render();
}

function loadNews() {
    return run(async () => {
        const data = await request();
        allNews = data.news;
        csrfToken = typeof data.csrf === 'string' ? data.csrf : '';
        searchEl.value = '';
        applyFilter();
        message.textContent = 'Список загружен.';
    });
}

form.addEventListener('submit', event => {
    event.preventDefault();
    if (busy) return;
    const fields = new FormData(form);
    const title = fields.get('title');
    const content = fields.get('content');
    if (editingId !== null) {
        run(async () => {
            const payload = {
                action: 'update',
                id: parseInt(editIdField.value, 10),
                title: title,
                content: content
            };
            const data = await request(payload);
            const index = allNews.findIndex(row => String(row.id) === String(data.item.id));
            if (index !== -1) {
                allNews[index] = data.item;
            }
            applyFilter();
            resetForm();
            message.textContent = 'Новость обновлена.';
        });
    } else {
        const payload = {
            action: 'create',
            title: title,
            content: content
        };
        run(async () => {
            const data = await request(payload);
            allNews.unshift(data.item);
            applyFilter();
            form.reset();
            message.textContent = 'Новость добавлена.';
        });
    }
});

cancelEdit.addEventListener('click', () => {
    resetForm();
    message.textContent = 'Редактирование отменено.';
});

searchEl.addEventListener('input', applyFilter);

reload.addEventListener('click', loadNews);
loadNews();
