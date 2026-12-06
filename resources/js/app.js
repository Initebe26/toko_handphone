import Alpine from 'alpinejs';

window.Alpine = Alpine;

document.addEventListener('alpine:init', () => {
    Alpine.data('imagePreview', (initialUrl = '') => ({
        previewUrl: initialUrl,
        updatePreview(event) {
            const file = event.target.files[0];
            if (file) {
                this.previewUrl = URL.createObjectURL(file);
            }
        }
    }));
});

Alpine.start();
