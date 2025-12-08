const toggleBtn = document.getElementById('toggle-btn');
const body = document.body;

//dark mode
toggleBtn.addEventListener('click', () => {
    body.classList.toggle('dark-mode');
    body.classList.toggle('light-mode');

    if(body.classList.contains('dark-mode')) {
        toggleBtn.classList.remove('bx-moon-star');
        toggleBtn.classList.add('bx-sun');
    } else {
        toggleBtn.classList.remove('bx-sun');
        toggleBtn.classList.add('bx-moon-star')
    }
})