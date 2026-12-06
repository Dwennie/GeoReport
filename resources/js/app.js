import '../css/app.css';
import { initGeoMaps } from './geo-map';

function getStoredAppearance() {
    const cookieMatch = document.cookie.match(/(?:^|;\s*)appearance=([^;]+)/);
    return cookieMatch?.[1] || localStorage.getItem('appearance') || 'system';
}

function applyAppearance(mode) {
    const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
    const resolvedDark = mode === 'dark' || (mode === 'system' && prefersDark);

    document.documentElement.classList.toggle('dark', resolvedDark);
    document.documentElement.style.colorScheme = resolvedDark ? 'dark' : 'light';

    document.querySelectorAll('[data-theme-icon="sun"]').forEach((el) => {
        el.classList.toggle('hidden', !resolvedDark);
    });
    document.querySelectorAll('[data-theme-icon="moon"]').forEach((el) => {
        el.classList.toggle('hidden', resolvedDark);
    });

    document.querySelectorAll('[data-theme-set]').forEach((btn) => {
        const active = btn.dataset.themeSet === mode;
        btn.setAttribute('aria-checked', active ? 'true' : 'false');
        btn.classList.toggle('bg-card', active);
        btn.classList.toggle('text-foreground', active);
        btn.classList.toggle('shadow-xs', active);
        btn.classList.toggle('text-muted-foreground', !active);
    });
}

function setAppearance(mode) {
    localStorage.setItem('appearance', mode);
    document.cookie = `appearance=${mode};path=/;max-age=31536000;SameSite=Lax`;
    applyAppearance(mode);
}

function initThemeControls() {
    applyAppearance(getStoredAppearance());

    window
        .matchMedia('(prefers-color-scheme: dark)')
        .addEventListener('change', () => {
            if (getStoredAppearance() === 'system') {
                applyAppearance('system');
            }
        });

    document.querySelectorAll('[data-theme-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const isDark = document.documentElement.classList.contains('dark');
            setAppearance(isDark ? 'light' : 'dark');
        });
    });

    document.querySelectorAll('[data-theme-set]').forEach((btn) => {
        btn.addEventListener('click', () => {
            setAppearance(btn.dataset.themeSet || 'system');
        });
    });
}

function initDrawers() {
    const drawer = document.querySelector('[data-mobile-drawer]');
    if (!drawer) return;

    const openDrawer = () => {
        drawer.classList.remove('hidden');
        drawer.classList.add('flex');
    };

    const closeDrawer = () => {
        drawer.classList.add('hidden');
        drawer.classList.remove('flex');
    };

    document.querySelectorAll('[data-drawer-open]').forEach((btn) => {
        btn.addEventListener('click', openDrawer);
    });

    document.querySelectorAll('[data-drawer-close]').forEach((btn) => {
        btn.addEventListener('click', closeDrawer);
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape' && !drawer.classList.contains('hidden')) {
            closeDrawer();
        }
    });
}

function initDropdowns() {
    const dropdowns = Array.from(document.querySelectorAll('[data-dropdown]'));
    if (dropdowns.length === 0) return;

    const closeAll = () => {
        dropdowns.forEach((root) => {
            const trigger = root.querySelector('[data-dropdown-trigger]');
            const menu = root.querySelector('[data-dropdown-menu]');
            menu?.classList.add('hidden');
            trigger?.setAttribute('aria-expanded', 'false');
        });
    };

    dropdowns.forEach((root) => {
        const trigger = root.querySelector('[data-dropdown-trigger]');
        const menu = root.querySelector('[data-dropdown-menu]');
        if (!trigger || !menu) return;

        trigger.addEventListener('click', (e) => {
            e.stopPropagation();
            const isHidden = menu.classList.contains('hidden');
            closeAll();
            if (isHidden) {
                menu.classList.remove('hidden');
                trigger.setAttribute('aria-expanded', 'true');
            }
        });
    });

    document.addEventListener('click', (e) => {
        if (!e.target.closest?.('[data-dropdown]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') {
            closeAll();
        }
    });
}

function initModalsAndLightbox() {
    document.querySelectorAll('[data-modal-open]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const id = trigger.getAttribute('data-modal-open');
            const dialog = id ? document.getElementById(id) : null;
            if (dialog && typeof dialog.showModal === 'function') {
                dialog.showModal();
            }
        });
    });

    document.querySelectorAll('[data-modal-close]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const dialog = btn.closest('dialog');
            if (dialog && typeof dialog.close === 'function') {
                dialog.close();
            }
        });
    });

    document.querySelectorAll('dialog').forEach((dialog) => {
        dialog.addEventListener('click', (e) => {
            if (e.target === dialog) {
                dialog.close();
            }
        });
    });

    const lightbox = document.getElementById('evidence-lightbox');
    if (lightbox) {
        const img = lightbox.querySelector('[data-lightbox-img]');
        const caption = lightbox.querySelector('[data-lightbox-caption]');
        document.querySelectorAll('[data-lightbox-src]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (img) {
                    img.src = btn.getAttribute('data-lightbox-src') || '';
                    img.alt = btn.getAttribute('data-lightbox-alt') || '';
                }
                if (caption) {
                    caption.textContent =
                        btn.getAttribute('data-lightbox-alt') || '';
                }
                lightbox.showModal();
            });
        });
    }
}

function initPasswordToggles() {
    document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const targetId = btn.getAttribute('data-toggle-password');
            const input = targetId ? document.getElementById(targetId) : null;
            if (!input) return;
            const nextType = input.type === 'password' ? 'text' : 'password';
            input.type = nextType;
            const showIcon = btn.querySelector('[data-eye-show]');
            const hideIcon = btn.querySelector('[data-eye-hide]');
            showIcon?.classList.toggle('hidden', nextType === 'text');
            hideIcon?.classList.toggle('hidden', nextType === 'password');
            btn.setAttribute(
                'aria-label',
                nextType === 'text' ? 'Hide password' : 'Show password'
            );
        });
    });
}

function initBulkSelection() {
    document.querySelectorAll('[data-bulk-root]').forEach((root) => {
        const bar = root.querySelector('[data-bulk-bar]');
        const countEl = root.querySelector('[data-bulk-count]');
        const selectAllInputs = Array.from(
            root.querySelectorAll('[data-select-all]')
        );
        const itemInputs = Array.from(
            root.querySelectorAll('[data-select-item]')
        );
        const hiddenContainer = root.querySelector('[data-bulk-ids]');

        const sync = () => {
            const checkedIds = Array.from(
                new Set(
                    itemInputs
                        .filter((input) => input.checked)
                        .map((input) => input.value)
                )
            );

            const allChecked =
                itemInputs.length > 0 && checkedIds.length === itemInputs.length;
            selectAllInputs.forEach((allBox) => {
                allBox.checked = allChecked;
            });

            if (countEl) {
                countEl.textContent = String(checkedIds.length);
            }
            if (bar) {
                bar.classList.toggle('hidden', checkedIds.length === 0);
                bar.classList.toggle('flex', checkedIds.length > 0);
            }

            if (hiddenContainer) {
                hiddenContainer.innerHTML = '';
                checkedIds.forEach((id) => {
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'ids[]';
                    hidden.value = id;
                    hiddenContainer.appendChild(hidden);
                });
            }

            document
                .querySelectorAll('[data-bulk-confirm-count]')
                .forEach((el) => {
                    el.textContent = String(checkedIds.length);
                });
        };

        selectAllInputs.forEach((allBox) => {
            allBox.addEventListener('change', () => {
                const targetState = allBox.checked;
                itemInputs.forEach((input) => {
                    input.checked = targetState;
                });
                sync();
            });
        });

        itemInputs.forEach((input) => {
            input.addEventListener('change', () => {
                const targetVal = input.value;
                itemInputs.forEach((peer) => {
                    if (peer !== input && peer.value === targetVal) {
                        peer.checked = input.checked;
                    }
                });
                sync();
            });
        });

        root.querySelector('[data-bulk-clear]')?.addEventListener('click', () => {
            itemInputs.forEach((input) => {
                input.checked = false;
            });
            sync();
        });

        document
            .querySelectorAll('[data-bulk-submit]')
            .forEach((submitBtn) => {
                submitBtn.addEventListener('click', () => {
                    const actionInput = root.querySelector(
                        '[data-bulk-action-input]'
                    );
                    const form = root.querySelector('[data-bulk-form]');
                    if (actionInput && form) {
                        actionInput.value =
                            submitBtn.getAttribute('data-bulk-submit') || '';
                        form.submit();
                    }
                });
            });
    });
}

function initPhotoUploaders() {
    document.querySelectorAll('[data-photo-upload]').forEach((root) => {
        const input = root.querySelector('input[type="file"]');
        const listEl = root.querySelector('[data-photo-previews]');
        const addBtn = root.querySelector('[data-photo-add]');
        const max = parseInt(root.dataset.maxPhotos || '5', 10);
        const maxMb = parseInt(root.dataset.maxMb || '10', 10);

        if (!input || !listEl || !addBtn) return;

        let files = [];

        const syncInput = () => {
            const dt = new DataTransfer();
            files.forEach((file) => dt.items.add(file));
            input.files = dt.files;
            addBtn.classList.toggle('hidden', files.length >= max);
        };

        const render = () => {
            listEl.querySelectorAll('[data-photo-item]').forEach((n) => n.remove());
            files.forEach((file, idx) => {
                const url = URL.createObjectURL(file);
                const wrapper = document.createElement('div');
                wrapper.dataset.photoItem = 'true';
                wrapper.className =
                    'group relative size-20 shrink-0 overflow-hidden rounded-lg border border-border bg-muted';

                const img = document.createElement('img');
                img.src = url;
                img.alt = file.name;
                img.className = 'size-full object-cover';
                img.onload = () => URL.revokeObjectURL(url);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.ariaLabel = `Remove ${file.name}`;
                removeBtn.className =
                    'absolute top-1 right-1 flex size-5 cursor-pointer items-center justify-center rounded-full bg-black/75 text-white transition-opacity hover:bg-black';
                removeBtn.innerHTML =
                    '<svg class="size-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18M6 6l12 12"/></svg>';
                removeBtn.addEventListener('click', () => {
                    files.splice(idx, 1);
                    syncInput();
                    render();
                });

                wrapper.appendChild(img);
                wrapper.appendChild(removeBtn);
                listEl.insertBefore(wrapper, addBtn);
            });
        };

        addBtn.addEventListener('click', () => input.click());

        input.addEventListener('change', () => {
            const maxBytes = maxMb * 1024 * 1024;
            const added = Array.from(input.files || [])
                .filter((f) => f.size <= maxBytes)
                .slice(0, Math.max(0, max - files.length));

            files = [...files, ...added];
            syncInput();
            render();
        });
    });
}

function initAdminCrudModals() {
    // Category modal
    const catDialog = document.getElementById('category-modal');
    if (catDialog) {
        const form = catDialog.querySelector('form');
        const methodInput = catDialog.querySelector('[data-method-input]');
        const titleEl = catDialog.querySelector('[data-modal-title]');
        const submitEl = catDialog.querySelector('[data-modal-submit]');
        const nameInput = catDialog.querySelector('#cat-name');
        const descInput = catDialog.querySelector('#cat-desc');
        const colorInput = catDialog.querySelector('#cat-color');
        const activeInput = catDialog.querySelector('#cat-active');
        const colorSwatches = Array.from(
            catDialog.querySelectorAll('[data-color-swatch]')
        );

        const highlightColor = (hex) => {
            if (colorInput) colorInput.value = hex;
            colorSwatches.forEach((btn) => {
                const match =
                    (btn.dataset.colorSwatch || '').toUpperCase() ===
                    hex.toUpperCase();
                btn.classList.toggle('scale-110', match);
                btn.classList.toggle('border-foreground', match);
                btn.classList.toggle('border-transparent', !match);
            });
        };

        colorSwatches.forEach((btn) => {
            btn.addEventListener('click', () => {
                highlightColor(btn.dataset.colorSwatch || '#10B981');
            });
        });

        document.querySelectorAll('[data-create-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.storeUrl || '';
                if (methodInput) methodInput.value = 'POST';
                if (titleEl) titleEl.textContent = 'Add category';
                if (submitEl) submitEl.textContent = 'Add category';
                if (nameInput) nameInput.value = '';
                if (descInput) descInput.value = '';
                if (activeInput) activeInput.checked = true;
                highlightColor('#10B981');
                catDialog.showModal();
            });
        });

        document.querySelectorAll('[data-edit-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.updateUrl || '';
                if (methodInput) methodInput.value = 'PUT';
                if (titleEl) titleEl.textContent = 'Edit category';
                if (submitEl) submitEl.textContent = 'Save changes';
                if (nameInput) nameInput.value = btn.dataset.name || '';
                if (descInput) descInput.value = btn.dataset.description || '';
                if (activeInput) {
                    activeInput.checked = btn.dataset.active === '1';
                }
                highlightColor(btn.dataset.color || '#10B981');
                catDialog.showModal();
            });
        });
    }

    // Category delete modal
    const delCatDialog = document.getElementById('delete-category-modal');
    if (delCatDialog) {
        const form = delCatDialog.querySelector('form');
        const nameEl = delCatDialog.querySelector('[data-delete-name]');
        document.querySelectorAll('[data-delete-category]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.deleteUrl || '';
                if (nameEl) nameEl.textContent = btn.dataset.name || '';
                delCatDialog.showModal();
            });
        });
    }

    // Barangay modal
    const brgyDialog = document.getElementById('barangay-modal');
    if (brgyDialog) {
        const form = brgyDialog.querySelector('form');
        const methodInput = brgyDialog.querySelector('[data-method-input]');
        const titleEl = brgyDialog.querySelector('[data-modal-title]');
        const descEl = brgyDialog.querySelector('[data-modal-desc]');
        const submitEl = brgyDialog.querySelector('[data-modal-submit]');
        const nameInput = brgyDialog.querySelector('#brgy-name');
        const sectorSelect = brgyDialog.querySelector('#brgy-sector');

        document.querySelectorAll('[data-create-barangay]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.storeUrl || '';
                if (methodInput) methodInput.value = 'POST';
                if (titleEl) titleEl.textContent = 'Add barangay';
                if (descEl) {
                    descEl.textContent =
                        'Register a barangay in the Municipality of Loon, Bohol.';
                }
                if (submitEl) submitEl.textContent = 'Add barangay';
                if (nameInput) nameInput.value = '';
                if (sectorSelect && sectorSelect.options.length > 0) {
                    sectorSelect.selectedIndex = 0;
                }
                brgyDialog.showModal();
            });
        });

        document.querySelectorAll('[data-edit-barangay]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.updateUrl || '';
                if (methodInput) methodInput.value = 'PUT';
                if (titleEl) titleEl.textContent = 'Edit barangay';
                if (descEl) {
                    descEl.textContent =
                        'Update this barangay name or geographic sector. Linked reports and accounts stay in sync.';
                }
                if (submitEl) submitEl.textContent = 'Save changes';
                if (nameInput) nameInput.value = btn.dataset.name || '';
                if (sectorSelect) {
                    sectorSelect.value = btn.dataset.district || 'Poblacion';
                }
                brgyDialog.showModal();
            });
        });
    }

    // Barangay delete modal
    const delBrgyDialog = document.getElementById('delete-barangay-modal');
    if (delBrgyDialog) {
        const form = delBrgyDialog.querySelector('form');
        const nameEl = delBrgyDialog.querySelector('[data-delete-name]');
        document.querySelectorAll('[data-delete-barangay]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.deleteUrl || '';
                if (nameEl) nameEl.textContent = btn.dataset.name || '';
                delBrgyDialog.showModal();
            });
        });
    }

    // Edit user role modal
    const userRoleDialog = document.getElementById('edit-user-role-modal');
    if (userRoleDialog) {
        const form = userRoleDialog.querySelector('form');
        const userLabel = userRoleDialog.querySelector('[data-user-label]');
        const roleSelect = userRoleDialog.querySelector('#edit-user-role');
        const barangaySelect =
            userRoleDialog.querySelector('#edit-user-barangay');
        const statusSelect = userRoleDialog.querySelector('#edit-user-status');

        document.querySelectorAll('[data-edit-user]').forEach((btn) => {
            btn.addEventListener('click', () => {
                if (form) form.action = btn.dataset.roleUrl || '';
                if (userLabel) {
                    userLabel.textContent = `${btn.dataset.name || ''} (${btn.dataset.email || ''})`;
                }
                if (roleSelect) roleSelect.value = btn.dataset.role || 'citizen';
                if (barangaySelect) {
                    barangaySelect.value =
                        btn.dataset.barangay || 'Moto Sur (Pob.)';
                }
                if (statusSelect) {
                    statusSelect.value = btn.dataset.status || 'active';
                }
                userRoleDialog.showModal();
            });
        });
    }
}

function initToasts() {
    document.querySelectorAll('[data-toast]').forEach((toast) => {
        const closeBtn = toast.querySelector('[data-toast-close]');
        const dismiss = () => toast.remove();
        closeBtn?.addEventListener('click', dismiss);
        setTimeout(dismiss, 5000);
    });
}

document.addEventListener('DOMContentLoaded', () => {
    initThemeControls();
    initDrawers();
    initDropdowns();
    initModalsAndLightbox();
    initPasswordToggles();
    initBulkSelection();
    initPhotoUploaders();
    initAdminCrudModals();
    initToasts();
    initGeoMaps();
});
