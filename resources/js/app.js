import Alpine from 'alpinejs';
import Trix from 'trix';
import 'trix/dist/trix.css';

window.Trix = Trix;

// ── Trix: tambahkan tombol "Sisipkan Gambar / File" ke toolbar ──
// (Trix bawaan hanya mendukung drag-drop & paste untuk lampiran)
document.addEventListener('trix-initialize', (event) => {
    const editorEl = event.target;
    if (editorEl.dataset.attachInit) return;
    editorEl.dataset.attachInit = '1';

    // Hidden file input pemicu dialog pilih file
    const fileInput = document.createElement('input');
    fileInput.type = 'file';
    fileInput.accept = 'image/*,.pdf,.doc,.docx,.xls,.xlsx';
    fileInput.style.display = 'none';
    editorEl.parentNode.insertBefore(fileInput, editorEl.nextSibling);

    fileInput.addEventListener('change', () => {
        Array.from(fileInput.files).forEach((file) => {
            const attachment = Trix.Attachment.attachmentForFile(file);
            editorEl.editor.insertAttachment(attachment);
        });
        fileInput.value = '';
    });

    // Tombol pada toolbar
    const toolbar = editorEl.toolbarElement;
    const group = toolbar.querySelector('.trix-button-group--file-tools')
        || toolbar.querySelector('.trix-button-group');
    if (group) {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'trix-button';
        btn.style.width = 'auto';
        btn.style.padding = '0 0.6rem';
        btn.textContent = 'Gambar / File';
        btn.title = 'Sisipkan gambar atau file';
        btn.addEventListener('click', () => fileInput.click());
        group.appendChild(btn);
    }
});

// ── Trix rich-text editor: upload lampiran (gambar & file) ke server ──
document.addEventListener('trix-attachment-add', (event) => {
    const attachment = event.attachment;
    if (!attachment.file) {
        return; // link/paste tanpa file — abaikan
    }

    const form = new FormData();
    form.append('file', attachment.file);

    const tokenEl = document.querySelector('meta[name="csrf-token"]');
    const xhr = new XMLHttpRequest();
    xhr.open('POST', '/admin/konten/upload', true);
    xhr.setRequestHeader('X-CSRF-TOKEN', tokenEl ? tokenEl.content : '');
    xhr.setRequestHeader('Accept', 'application/json');

    xhr.upload.addEventListener('progress', (e) => {
        if (e.lengthComputable) {
            attachment.setUploadProgress(Math.round((e.loaded / e.total) * 100));
        }
    });

    xhr.addEventListener('load', () => {
        if (xhr.status >= 200 && xhr.status < 300) {
            try {
                const data = JSON.parse(xhr.responseText);
                attachment.setAttributes({ url: data.url, href: data.url });
            } catch (err) {
                attachment.remove();
                alert('Respon server tidak valid saat mengunggah lampiran.');
            }
        } else {
            attachment.remove();
            let msg = 'Gagal mengunggah lampiran.';
            try {
                const data = JSON.parse(xhr.responseText);
                if (data.message) msg = data.message;
            } catch (err) { /* abaikan */ }
            alert(msg);
        }
    });

    xhr.addEventListener('error', () => {
        attachment.remove();
        alert('Gagal mengunggah lampiran (kesalahan jaringan).');
    });

    xhr.send(form);
});

// Accessibility widget
Alpine.data('accessibilityWidget', () => ({
    open: false,
    fontSize: parseFloat(localStorage.getItem('ppid-font-scale') || '1'),
    highContrast: localStorage.getItem('ppid-high-contrast') === 'true',

    init() {
        this.applyFontSize();
        this.applyHighContrast();
    },

    increaseFontSize() {
        if (this.fontSize < 1.4) {
            this.fontSize = Math.round((this.fontSize + 0.1) * 10) / 10;
            this.applyFontSize();
        }
    },

    decreaseFontSize() {
        if (this.fontSize > 0.8) {
            this.fontSize = Math.round((this.fontSize - 0.1) * 10) / 10;
            this.applyFontSize();
        }
    },

    applyFontSize() {
        document.documentElement.style.setProperty('--font-scale', this.fontSize);
        localStorage.setItem('ppid-font-scale', this.fontSize);
    },

    toggleHighContrast() {
        this.highContrast = !this.highContrast;
        this.applyHighContrast();
    },

    applyHighContrast() {
        document.body.classList.toggle('high-contrast', this.highContrast);
        localStorage.setItem('ppid-high-contrast', this.highContrast);
    },

    resetDefaults() {
        this.fontSize = 1;
        this.highContrast = false;
        this.applyFontSize();
        this.applyHighContrast();
    }
}));

window.Alpine = Alpine;
Alpine.start();
