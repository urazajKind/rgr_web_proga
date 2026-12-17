const form = document.querySelector('#add');
const list = document.querySelector('#list');
const status = document.querySelector('#status');

async function request(method = 'GET', body) {
    const response = await fetch('api-news.php', {
        method,
        headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': form.dataset.csrf },
        body: body && JSON.stringify(body),
    });
    const data = await response.json();
    if (!response.ok) throw new Error(data.error);
    return data;
}

async function load() {
    status.textContent = 'Загрузка…';
    const { items } = await request();
    list.replaceChildren(...items.map((item) => {
        const row = document.createElement('p');
        const button = document.createElement('button');
        row.textContent = `${item.sport}: ${item.title} `;
        button.textContent = 'Удалить';
        button.onclick = () => confirm('Удалить новость?') && run(() => request('DELETE', { id: Number(item.id) }));
        row.append(button);
        return row;
    }));
    status.textContent = items.length ? 'Загружено' : 'Список пуст';
}

async function run(action) {
    try {
        await action();
        await load();
    } catch (error) {
        status.textContent = 'Ошибка: ' + error.message;
    }
}

document.querySelector('#load').onclick = () => run(async () => {});
form.onsubmit = (event) => {
    event.preventDefault();
    run(async () => {
        await request('POST', Object.fromEntries(new FormData(form)));
        form.reset();
    });
};
