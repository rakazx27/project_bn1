const menuToggle = document.querySelector('.menu-toggle input');
// ini mau ngambil menu toggle dan ini mau ngambil si inputnya dulu
const nav = document.querySelector('nav ul');
// yg ini ambil si navnya kita ambil si nav ul


menuToggle.addEventListener('click', function() {
    nav.classList.toggle('slide');
});