export function registerPropertyMedia(Alpine) {
    Alpine.data('propertyGallery', (images = []) => ({
        images,
        active: 0,
        ready: true,
        failed: false,
        get current() { return this.images[this.active]; },
        move(direction) { this.select((this.active + direction + this.images.length) % this.images.length); },
        select(index) { if (index !== this.active) { this.ready = false; this.failed = false; this.active = index; } },
        async retry() {
            this.failed = false;
            this.ready = false;
            const image = this.$refs.mainPhoto;
            image.removeAttribute('src');
            await this.$nextTick();
            image.src = this.current.url;
        },
        open() { if (this.images.length && !this.failed && this.ready) this.$refs.lightbox.showModal(); },
    }));

    Alpine.data('propertyPhotoUpload', (messages) => ({
        busy: false,
        selected: 0,
        converted: 0,
        error: '',
        async submit() {
            if (this.busy) return;
            const form = this.$el;
            if (!form.reportValidity()) return;
            const files = [...this.$refs.photos.files];
            if (!files.length || files.length > 12) { this.error = messages.count; return; }
            this.busy = true;
            this.error = '';
            this.converted = 0;
            try {
                const body = new FormData(form);
                body.delete('images[]');
                for (const file of files) {
                    if (!['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 12 * 1024 * 1024) throw new Error(messages.format);
                    const bitmap = await createImageBitmap(file, { imageOrientation: 'from-image' });
                    try {
                        if (bitmap.width * bitmap.height > 40_000_000) throw new Error(messages.format);
                        const scale = Math.min(1, 2000 / Math.max(bitmap.width, bitmap.height));
                        const canvas = document.createElement('canvas');
                        canvas.width = Math.max(1, Math.round(bitmap.width * scale));
                        canvas.height = Math.max(1, Math.round(bitmap.height * scale));
                        const context = canvas.getContext('2d');
                        context.fillStyle = '#ffffff';
                        context.fillRect(0, 0, canvas.width, canvas.height);
                        context.drawImage(bitmap, 0, 0, canvas.width, canvas.height);
                        const blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/webp', .82));
                        if (!blob || blob.type !== 'image/webp' || blob.size > 2 * 1024 * 1024) throw new Error(messages.format);
                        body.append('images[]', blob, `photo-${this.converted + 1}.webp`);
                        this.converted++;
                    } finally { bitmap.close(); }
                }
                const response = await fetch(form.action, {
                    method: 'POST', headers: { Accept: 'application/json', 'X-CSRF-TOKEN': body.get('_token') }, body,
                });
                const result = await response.json().catch(() => ({}));
                if (!response.ok) throw new Error(Object.values(result.errors || {}).flat().join(' ') || result.message || messages.failed);
                window.location.reload();
            } catch (error) {
                this.error = error.message || messages.failed;
                this.$nextTick(() => this.$refs.uploadError.focus());
            } finally { this.busy = false; }
        },
    }));
}
