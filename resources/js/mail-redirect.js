// Pengalihan ke email setelah pesan terkirim: Gmail web di desktop, aplikasi email di handphone
document.addEventListener('alpine:init', () => {
    Alpine.data('mailRedirect', ({ gmail, mailto, seconds = 4 }) => ({
        left: seconds,
        url: gmail,

        init() {
            const isMobile = /Android|iPhone|iPad|iPod|Mobile/i.test(navigator.userAgent)
                || (navigator.maxTouchPoints > 1 && /Macintosh/.test(navigator.userAgent)); // iPad tanpa "Mobile"
            this.url = isMobile ? mailto : gmail;

            const timer = setInterval(() => {
                if (--this.left > 0) return;
                clearInterval(timer);
                window.location.href = this.url;
            }, 1000);
        },
    }));
});
