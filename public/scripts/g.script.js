document.addEventListener('DOMContentLoaded', function() {
    let menubar = document.querySelector('#menu-bar');
    let mynav = document.querySelector('.barra-navegacion');

    if (menubar && mynav) {
        menubar.onclick = () => {
            menubar.classList.toggle('fa-times');
            mynav.classList.toggle('active');
        };
    }
});