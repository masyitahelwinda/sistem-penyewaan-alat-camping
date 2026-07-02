document.addEventListener('DOMContentLoaded', function() {

    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    if (hamburger) {
        hamburger.addEventListener('click', function() {
            navLinks.classList.toggle('show');
        });
    }

    const menuLinks = document.querySelectorAll('.sidebar .menu a');
    menuLinks.forEach(function(link) {
        if (link.getAttribute('href') === window.location.pathname.split('/').pop()) {
            link.classList.add('active');
        }
    });

    const hargaInput = document.getElementById('harga_sewa');
    if (hargaInput) {
        hargaInput.addEventListener('input', function(e) {
            let value = this.value.replace(/[^0-9]/g, '');
            if (value) this.value = value.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        });
    }

    const tglSewa = document.getElementById('tgl_sewa');
    const tglKembali = document.getElementById('tgl_kembali');
    if (tglSewa && tglKembali) {
        const today = new Date().toISOString().split('T')[0];
        tglSewa.setAttribute('min', today);
        tglKembali.setAttribute('min', today);
    }

});
