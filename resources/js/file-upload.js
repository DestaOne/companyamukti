// Perilaku <x-ui.file-upload>: pratinjau gambar, dan tolak file di atas batas (KB) sebelum terkirim
document.addEventListener('alpine:init', () => {
    window.Alpine.data('fileUpload', (current, maxKb) => ({
        preview: current,

        pick(event) {
            const file = event.target.files[0];
            if (!file) return;

            if (file.size > maxKb * 1024) {
                event.target.value = ''; // batalkan pilihan agar file besar tidak ikut terkirim
                this.$dispatch('flash', {
                    type: 'error',
                    title: 'Gambar Terlalu Besar',
                    message: `Gambar terlalu besar. Ukuran maksimal ${maxKb / 1024} MB.`,
                });
                return;
            }

            this.preview = URL.createObjectURL(file);
        },
    }));
});
