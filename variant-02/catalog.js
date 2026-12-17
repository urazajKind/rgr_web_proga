const button = document.querySelector('#toggle');
document.querySelector('#count').textContent = document.querySelectorAll('.card').length;
let hidden = false;
button.addEventListener('click', () => {
    hidden = !hidden;
    document.querySelectorAll('.summary').forEach((p) => (p.hidden = hidden));
    button.textContent = hidden ? 'Показать описания' : 'Скрыть описания';
});
