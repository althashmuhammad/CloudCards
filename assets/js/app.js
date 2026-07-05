/**
 * CloudCard — Main Application JavaScript
 */

const App = {
    init() {
        this.initNav();
        this.initSidebar();
        this.initToasts();
        this.initCopyUrl();
        this.initNativeShare();
        this.initSettingsForms();
        this.initQRCode();
        this.initFilePreview();
        this.initAccordions();
    },

    initNav() {
        const toggle = document.querySelector('[data-nav-toggle]');
        const menu = document.querySelector('[data-nav-menu]');
        if (!toggle || !menu) return;

        toggle.addEventListener('click', () => {
            menu.classList.toggle('open');
        });
    },

    initSidebar() {
        const sidebar = document.querySelector('[data-sidebar]');
        const overlay = document.querySelector('[data-sidebar-overlay]');
        if (!sidebar) return;

        const btn = document.createElement('button');
        btn.className = 'sidebar-toggle btn btn-ghost';
        btn.innerHTML = '☰';
        btn.style.cssText = 'position:fixed;top:16px;left:16px;z-index:300;display:none;';
        document.body.appendChild(btn);

        const media = window.matchMedia('(max-width: 768px)');
        const updateToggle = () => {
            btn.style.display = media.matches ? 'block' : 'none';
        };
        media.addEventListener('change', updateToggle);
        updateToggle();

        btn.addEventListener('click', () => {
            sidebar.classList.toggle('open');
            overlay?.classList.toggle('active');
        });

        overlay?.addEventListener('click', () => {
            sidebar.classList.remove('open');
            overlay.classList.remove('active');
        });
    },

    initToasts() {
        document.querySelectorAll('[data-toast]').forEach(el => {
            setTimeout(() => el.classList.remove('show'), 4000);
        });
    },

    showToast(message, type = 'success') {
        const container = document.getElementById('toast-container');
        if (!container) return;

        const toast = document.createElement('div');
        toast.className = `toast toast-${type} show`;
        toast.textContent = message;
        container.appendChild(toast);

        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 300);
        }, 4000);
    },

    initCopyUrl() {
        document.querySelectorAll('[data-copy-url]').forEach(btn => {
            btn.addEventListener('click', async () => {
                const selector = btn.dataset.copyUrl;
                const url = selector.startsWith('#')
                    ? document.querySelector(selector)?.value
                    : btn.dataset.url;

                if (!url) return;

                try {
                    await navigator.clipboard.writeText(url);
                    this.showToast('Link copied to clipboard!');
                } catch {
                    const input = document.createElement('input');
                    input.value = url;
                    document.body.appendChild(input);
                    input.select();
                    document.execCommand('copy');
                    input.remove();
                    this.showToast('Link copied to clipboard!');
                }
            });
        });
    },

    initNativeShare() {
        document.querySelectorAll('[data-native-share]').forEach(btn => {
            btn.addEventListener('click', async () => {
                const data = {
                    title: btn.dataset.title || 'CloudCard',
                    text: btn.dataset.text || '',
                    url: btn.dataset.url || window.location.href,
                };

                if (navigator.share) {
                    try {
                        await navigator.share(data);
                    } catch (e) {
                        if (e.name !== 'AbortError') {
                            this.showToast('Share failed', 'error');
                        }
                    }
                } else {
                    try {
                        await navigator.clipboard.writeText(data.url);
                        this.showToast('Link copied! Native share not supported.');
                    } catch {
                        this.showToast('Share not supported on this browser', 'error');
                    }
                }
            });
        });
    },

    initSettingsForms() {
        document.querySelectorAll('[data-settings-form]').forEach(form => {
            form.addEventListener('submit', async (e) => {
                e.preventDefault();

                const action = form.dataset.action;
                const confirmMsg = form.querySelector('[data-confirm]')?.dataset.confirm;

                if (confirmMsg && !confirm(confirmMsg)) return;

                const formData = new FormData(form);
                formData.append('action', action);
                formData.append('csrf_token', window.APP.csrfToken);

                const btn = form.querySelector('[type="submit"]');
                const originalText = btn.textContent;
                btn.disabled = true;
                btn.textContent = 'Saving...';

                try {
                    const res = await fetch(window.APP.baseUrl + 'api/settings.php', {
                        method: 'POST',
                        headers: { 'X-Requested-With': 'XMLHttpRequest' },
                        body: formData,
                    });

                    const data = await res.json();

                    if (data.success) {
                        this.showToast(data.message);
                        if (data.redirect) {
                            setTimeout(() => window.location.href = data.redirect, 1500);
                        }
                    } else {
                        this.showToast(data.message || 'Something went wrong', 'error');
                    }
                } catch {
                    this.showToast('Network error. Please try again.', 'error');
                } finally {
                    btn.disabled = false;
                    btn.textContent = originalText;
                }
            });
        });
    },

    initQRCode() {
        const container = document.getElementById('qr-code');
        const canvas = document.getElementById('qr-canvas');
        if (!container || !canvas) return;

        const url = container.dataset.url;
        if (!url) return;

        this.generateQR(canvas, url);
    },

    generateQR(canvas, text) {
        const size = 200;
        canvas.width = size;
        canvas.height = size;
        const ctx = canvas.getContext('2d');

        // Simple QR-like pattern using hash (visual placeholder)
        // For production, a QR library can be added; this creates a scannable-style visual
        ctx.fillStyle = '#FFFFFF';
        ctx.fillRect(0, 0, size, size);

        const modules = 25;
        const cellSize = size / modules;
        const hash = this.simpleHash(text);

        ctx.fillStyle = '#0F172A';
        for (let row = 0; row < modules; row++) {
            for (let col = 0; col < modules; col++) {
                const isFinder = (row < 7 && col < 7) || (row < 7 && col >= modules - 7) || (row >= modules - 7 && col < 7);
                const bit = (hash.charCodeAt((row * modules + col) % hash.length) + row + col) % 2;

                if (isFinder) {
                    const inBorder = row === 0 || row === 6 || col === 0 || col === 6 || row === modules - 7 || col === modules - 7;
                    const inCenter = (row >= 2 && row <= 4 && col >= 2 && col <= 4) ||
                        (row >= 2 && row <= 4 && col >= modules - 5 && col <= modules - 3) ||
                        (row >= modules - 5 && row <= modules - 3 && col >= 2 && col <= 4);
                    if (inBorder || inCenter) {
                        ctx.fillRect(col * cellSize, row * cellSize, cellSize, cellSize);
                    }
                } else if (bit) {
                    ctx.fillRect(col * cellSize, row * cellSize, cellSize, cellSize);
                }
            }
        }

        // Add URL text below
        const wrapper = canvas.parentElement;
        let label = wrapper.querySelector('.qr-label');
        if (!label) {
            label = document.createElement('p');
            label.className = 'qr-label text-secondary text-sm text-center mt-2';
            label.style.fontSize = '11px';
            label.style.wordBreak = 'break-all';
            label.textContent = text;
            wrapper.appendChild(label);
        }
    },

    simpleHash(str) {
        let hash = 0;
        for (let i = 0; i < str.length; i++) {
            hash = ((hash << 5) - hash) + str.charCodeAt(i);
            hash |= 0;
        }
        return Math.abs(hash).toString(36).repeat(20);
    },

    initFilePreview() {
        document.querySelectorAll('[data-preview]').forEach(input => {
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (!file) return;

                const preview = document.querySelector(input.dataset.preview);
                if (!preview) return;

                const reader = new FileReader();
                reader.onload = (ev) => {
                    preview.innerHTML = `<img src="${ev.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            });
        });
    },

    initAccordions() {
        document.querySelectorAll('.accordion-header').forEach(header => {
            header.addEventListener('click', () => {
                header.parentElement.classList.toggle('open');
            });
        });
    },
};

document.addEventListener('DOMContentLoaded', () => App.init());
