const container = document.getElementById('container');
const registerBtn = document.getElementById('register');

const submitBtn = document.getElementById('submit');


registerBtn.addEventListener('click', () => {
    container.classList.add("active");
});

loginBtn.addEventListener('click', () => {
    container.classList.remove("active");
});