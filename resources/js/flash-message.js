// Perilaku <x-ui.flash-message>: popup dari session (nilai awal) atau dari event window 'flash', tertutup otomatis
document.addEventListener('alpine:init', () => {
    window.Alpine.data('flashMessage', (initial) => ({
        show: false,
        type: 'error',
        title: '',
        message: '',
        timer: null,

        init() {
            if (initial) this.open(initial);
        },

        open(detail) {
            Object.assign(this, detail, { show: true });
            clearTimeout(this.timer);
            this.timer = setTimeout(() => this.show = false, 4000);
        },
    }));
});
