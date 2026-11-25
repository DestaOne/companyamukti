// Perilaku drag untuk <x-admin.sortable-gallery>: pindah posisi tile, ukuran tile mengikuti slot barunya.
// Urutan dikirim lewat <input name="order[]"> di tiap tile (urutan DOM = urutan simpan), tanpa fetch.
document.addEventListener('alpine:init', () => {
    window.Alpine.data('sortableGallery', (tiles) => ({
        dirty: false,
        dragging: null,
        initial: [],
        tokens: (value) => value.split(/\s+/).filter(Boolean),

        init() {
            this.initial = this.ids();
        },

        items() {
            return [...this.$el.querySelectorAll('[data-sort-item]')];
        },

        ids() {
            return this.items().map((item) => item.dataset.id);
        },

        start(event) {
            const item = event.target.closest('[data-sort-item]');
            if (!item) return;

            this.dragging = item;
            event.dataTransfer.effectAllowed = 'move';
            event.dataTransfer.setData('text/plain', item.dataset.id); // Firefox butuh data agar drag jalan
            item.classList.add('opacity-40');
        },

        over(event) {
            if (!this.dragging) return;
            event.preventDefault();

            const target = event.target.closest('[data-sort-item]');
            if (!target || target === this.dragging) return;

            const items = this.items();
            items.indexOf(this.dragging) < items.indexOf(target) ? target.after(this.dragging) : target.before(this.dragging);
            this.sync();
        },

        end() {
            this.dragging?.classList.remove('opacity-40');
            this.dragging = null;
            this.dirty = this.ids().join() !== this.initial.join();
        },

        // Ukuran tile mengikuti posisi (slot), bukan fotonya
        sync() {
            const all = tiles.flatMap(this.tokens);
            this.items().forEach((item, i) => {
                item.classList.remove(...all);
                item.classList.add(...this.tokens(tiles[i % tiles.length]));
            });
        },
    }));
});
