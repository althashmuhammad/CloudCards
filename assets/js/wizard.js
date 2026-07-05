/**
 * CloudCard — Wizard Dynamic CRUD JavaScript
 */

const Wizard = {
    apiBase: window.APP?.baseUrl + 'api/',

    init() {
        this.initDynamicLists();
        this.initSocialForm();
        this.initSkillRanges();
        this.initCurrentJobToggle();
    },

    initDynamicLists() {
        document.querySelectorAll('.dynamic-list').forEach(list => {
            const api = list.dataset.api;
            const type = list.id.replace('-list', '');
            this.loadItems(list, api);

            const addBtn = document.querySelector(`[data-add-item="${type}"]`);
            if (addBtn) {
                addBtn.addEventListener('click', () => this.addItem(list, type));
            }
        });
    },

    async loadItems(list, api) {
        list.innerHTML = '<div class="loader" style="margin:20px auto"></div>';

        try {
            const formData = new FormData();
            formData.append('action', 'list');
            formData.append('csrf_token', window.APP.csrfToken);

            const res = await fetch(this.apiBase + api, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });

            const data = await res.json();
            list.innerHTML = '';

            if (data.success && data.data.length > 0) {
                const type = list.id.replace('-list', '');
                data.data.forEach(item => {
                    const el = this.createItemFromTemplate(type);
                    this.populateItem(el, item);
                    this.bindItemEvents(el, list, api);
                    list.appendChild(el);
                });
            } else {
                list.innerHTML = '<p class="text-secondary text-center" style="padding:20px">No items yet. Click the button below to add one.</p>';
            }
        } catch {
            list.innerHTML = '<p class="text-secondary text-center" style="padding:20px;color:#EF4444">Failed to load items.</p>';
        }
    },

    addItem(list, type) {
        const emptyMsg = list.querySelector('p.text-secondary');
        if (emptyMsg) emptyMsg.remove();

        const el = this.createItemFromTemplate(type);
        const api = list.dataset.api;
        this.bindItemEvents(el, list, api);
        list.appendChild(el);
        el.scrollIntoView({ behavior: 'smooth', block: 'center' });
    },

    createItemFromTemplate(type) {
        const template = document.getElementById(`${type}-template`);
        if (!template) return document.createElement('div');

        const clone = template.content.cloneNode(true);
        const el = clone.querySelector('.dynamic-item');
        return el;
    },

    populateItem(el, data) {
        el.dataset.id = data.id;

        el.querySelectorAll('[name]').forEach(field => {
            const name = field.name;
            if (data[name] === undefined || data[name] === null) return;

            if (field.type === 'checkbox') {
                field.checked = data[name] == 1;
            } else {
                field.value = data[name];
            }
        });

        const header = el.querySelector('.dynamic-item-header h3');
        if (header) {
            header.textContent = data.institution || data.company || data.title || data.skill_name || 'Item';
        }

        if (data.image) {
            let img = el.querySelector('.existing-image');
            if (!img) {
                img = document.createElement('img');
                img.className = 'existing-image';
                img.style.cssText = 'max-width:120px;border-radius:8px;margin-bottom:12px';
                const fileGroup = el.querySelector('[name="image"], [name="certificate_image"]')?.closest('.form-group');
                if (fileGroup) fileGroup.prepend(img);
            }
            img.src = window.APP.baseUrl + 'uploads/' + data.image;
            img.alt = 'Existing image';
        }

        if (data.certificate_image) {
            let img = el.querySelector('.existing-image');
            if (!img) {
                img = document.createElement('img');
                img.className = 'existing-image';
                img.style.cssText = 'max-width:120px;border-radius:8px;margin-bottom:12px';
                const fileGroup = el.querySelector('[name="certificate_image"]')?.closest('.form-group');
                if (fileGroup) fileGroup.prepend(img);
            }
            img.src = window.APP.baseUrl + 'uploads/' + data.certificate_image;
        }

        const range = el.querySelector('[data-skill-range]');
        if (range) this.updateSkillLabel(range);
    },

    bindItemEvents(el, list, api) {
        const saveBtn = el.querySelector('[data-save-item]');
        if (saveBtn) {
            saveBtn.addEventListener('click', () => this.saveItem(el, api, list));
        }

        const deleteBtn = el.querySelector('[data-delete-item]');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', () => this.deleteItem(el, api, list));
        }

        el.querySelectorAll('[data-skill-range]').forEach(range => {
            range.addEventListener('input', () => this.updateSkillLabel(range));
        });

        const currentJob = el.querySelector('[data-current-job]');
        const endDate = el.querySelector('[data-end-date]');
        if (currentJob && endDate) {
            currentJob.addEventListener('change', () => {
                endDate.disabled = currentJob.checked;
                if (currentJob.checked) endDate.value = '';
            });
        }
    },

    async saveItem(el, api, list) {
        const formData = new FormData();
        formData.append('action', 'save');
        formData.append('csrf_token', window.APP.csrfToken);

        const id = el.dataset.id;
        if (id) formData.append('id', id);

        el.querySelectorAll('[name]').forEach(field => {
            if (field.type === 'checkbox') {
                if (field.checked) formData.append(field.name, field.value);
            } else if (field.type === 'file') {
                if (field.files[0]) formData.append(field.name, field.files[0]);
            } else {
                formData.append(field.name, field.value);
            }
        });

        const saveBtn = el.querySelector('[data-save-item]');
        saveBtn.disabled = true;
        saveBtn.textContent = 'Saving...';

        try {
            const res = await fetch(this.apiBase + api, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });

            const data = await res.json();

            if (data.success) {
                el.dataset.id = data.id;
                App.showToast(data.message);
                saveBtn.textContent = 'Saved ✓';

                const header = el.querySelector('.dynamic-item-header h3');
                if (header) {
                    const institution = el.querySelector('[name="institution"]')?.value;
                    const company = el.querySelector('[name="company"]')?.value;
                    const title = el.querySelector('[name="title"]')?.value;
                    const skill = el.querySelector('[name="skill_name"]')?.value;
                    header.textContent = institution || company || title || skill || 'Item';
                }
            } else {
                App.showToast(data.message || 'Save failed', 'error');
                saveBtn.textContent = 'Save';
            }
        } catch {
            App.showToast('Network error', 'error');
            saveBtn.textContent = 'Save';
        } finally {
            saveBtn.disabled = false;
            setTimeout(() => { if (saveBtn.textContent.includes('✓')) saveBtn.textContent = 'Save'; }, 2000);
        }
    },

    async deleteItem(el, api, list) {
        const id = el.dataset.id;

        if (!id) {
            el.remove();
            return;
        }

        if (!confirm('Delete this item?')) return;

        const formData = new FormData();
        formData.append('action', 'delete');
        formData.append('id', id);
        formData.append('csrf_token', window.APP.csrfToken);

        try {
            const res = await fetch(this.apiBase + api, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                body: formData,
            });

            const data = await res.json();

            if (data.success) {
                el.remove();
                App.showToast(data.message);

                if (!list.querySelector('.dynamic-item')) {
                    list.innerHTML = '<p class="text-secondary text-center" style="padding:20px">No items yet. Click the button below to add one.</p>';
                }
            } else {
                App.showToast(data.message || 'Delete failed', 'error');
            }
        } catch {
            App.showToast('Network error', 'error');
        }
    },

    initSocialForm() {
        const form = document.getElementById('social-form');
        if (!form) return;

        form.addEventListener('submit', async (e) => {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('action', 'save');
            formData.append('csrf_token', window.APP.csrfToken);

            const btn = form.querySelector('[type="submit"]');
            btn.disabled = true;

            try {
                const res = await fetch(this.apiBase + 'social.php', {
                    method: 'POST',
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    body: formData,
                });

                const data = await res.json();

                if (data.success) {
                    App.showToast(data.message);
                    setTimeout(() => window.location.href = window.APP.baseUrl + 'wizard/preview.php', 1000);
                } else {
                    App.showToast(data.message || 'Save failed', 'error');
                }
            } catch {
                App.showToast('Network error', 'error');
            } finally {
                btn.disabled = false;
            }
        });
    },

    initSkillRanges() {
        document.querySelectorAll('[data-skill-range]').forEach(range => {
            range.addEventListener('input', () => this.updateSkillLabel(range));
            this.updateSkillLabel(range);
        });
    },

    updateSkillLabel(range) {
        const label = range.closest('.form-group')?.querySelector('[data-level-label]');
        if (!label) return;

        const val = parseInt(range.value);
        if (val >= 90) label.textContent = 'Expert';
        else if (val >= 70) label.textContent = 'Advanced';
        else if (val >= 50) label.textContent = 'Intermediate';
        else label.textContent = 'Beginner';
    },

    initCurrentJobToggle() {
        document.querySelectorAll('[data-current-job]').forEach(cb => {
            const endDate = cb.closest('.dynamic-item')?.querySelector('[data-end-date]');
            if (endDate && cb.checked) endDate.disabled = true;
        });
    },
};

document.addEventListener('DOMContentLoaded', () => Wizard.init());
