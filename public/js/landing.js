document.addEventListener('DOMContentLoaded', () => {
    const heroContainer = document.getElementById('heroContainer');
    const heroImage = document.getElementById('heroImage');
    const textLayer = document.getElementById('textLayer');

    // 1. Ubah warna foto
    setTimeout(() => {
        if(heroImage) heroImage.classList.add('colored');
    }, 800);

    // 2. Geser foto ke kiri & munculkan teks di kanan
    setTimeout(() => {
        if(heroContainer) heroContainer.classList.add('active-layout');
        if(textLayer) textLayer.classList.add('reveal');
    }, 1000); 
});