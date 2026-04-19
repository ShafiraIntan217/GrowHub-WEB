document.addEventListener('DOMContentLoaded', function() {
    // Interaksi untuk area Drop & Upload File
    const dropZone = document.getElementById('dropZone');
    const fileInput = document.getElementById('fileInput');

    // Ketika area upload diklik, picu klik pada input file tersembunyi
    dropZone.addEventListener('click', () => {
        fileInput.click();
    });

    // Ketika file dipilih
    fileInput.addEventListener('change', function() {
        if (this.files && this.files[0]) {
            const fileName = this.files[0].name;
            const uploadText = dropZone.querySelector('.upload-text');
            uploadText.textContent = `File terpilih: ${fileName}`;
            uploadText.style.color = '#0d4b9f';
        }
    });

    // Cegah form reload saat disubmit untuk keperluan demo
    const form = document.getElementById('umkmForm');
    form.addEventListener('submit', function(e) {
        e.preventDefault();
        alert('Formulir berhasil disimulasikan! (Data tidak benar-benar terkirim karena ini hanya mockup tampilan)');
    });
});