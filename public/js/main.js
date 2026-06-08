// Form validation and interactions
document.addEventListener('DOMContentLoaded', function() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            if (!validateForm(this)) {
                e.preventDefault();
            }
        });

        // Real-time validation
        const inputs = form.querySelectorAll('input[required]');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });

            input.addEventListener('input', function() {
                if (this.classList.contains('error')) {
                    validateField(this);
                }
            });
        });
    });

    // Add smooth animations
    addAnimations();
    setupPrinterModals();
    setupAttachmentDropdown();
    setupSidebarBranchMenu();
    setupMobileNav();
    setupLiveMonitor();
    setupPrinterStatusRefresh();
    setupAccountMenu();
    setupProfilePopup();
});

/**
 * Validate entire form
 */
function validateForm(form) {
    let isValid = true;
    const inputs = form.querySelectorAll('input[required]');
    
    inputs.forEach(input => {
        if (!validateField(input)) {
            isValid = false;
        }
    });
    
    return isValid;
}

/**
 * Validate single field
 */
function validateField(input) {
    clearError(input);
    let isValid = true;
    const value = input.value.trim();

    // Check if empty
    if (!value) {
        showError(input, 'This field is required');
        return false;
    }

    // Email validation
    if (input.type === 'email') {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showError(input, 'Please enter a valid email address');
            return false;
        }
    }

    // Password validation
    if (input.name === 'password' && value.length < 8) {
        showError(input, 'Password must be at least 8 characters');
        return false;
    }

    // Password confirmation
    if (input.name === 'password_confirm') {
        const passwordInput = input.form.querySelector('input[name="password"]');
        if (passwordInput && value !== passwordInput.value) {
            showError(input, 'Passwords do not match');
            return false;
        }
    }

    // Name validation
    if (input.name === 'name' && value.length < 2) {
        showError(input, 'Name must be at least 2 characters');
        return false;
    }

    input.classList.add('valid');
    return true;
}

/**
 * Show error message with Tailwind styling
 */
function showError(input, message) {
    clearError(input);
    
    input.classList.add('error');
    input.classList.remove('valid');
    input.classList.add('border-red-500', 'bg-red-50');
    input.classList.remove('border-gray-200', 'bg-gray-50');
    
    const errorDiv = document.createElement('div');
    errorDiv.className = 'error-message text-red-600 text-sm mt-2 flex items-center gap-2 animate-fade-in';
    errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i><span>${escapeHtml(message)}</span>`;
    input.parentNode.appendChild(errorDiv);
}

/**
 * Clear error message
 */
function clearError(input) {
    const errorDiv = input.parentNode.querySelector('.error-message');
    if (errorDiv) {
        errorDiv.remove();
    }
    
    input.classList.remove('error');
    input.classList.remove('border-red-500', 'bg-red-50');
    input.classList.add('border-gray-200', 'bg-gray-50');
}

/**
 * Show alert notification with Tailwind styling
 */
function showAlert(message, type = 'info', duration = 5000) {
    const alertDiv = document.createElement('div');
    
    let bgColor, textColor, icon;
    
    switch(type) {
        case 'success':
            bgColor = 'from-green-50 to-emerald-50';
            textColor = 'text-green-800';
            icon = 'fa-check-circle';
            break;
        case 'error':
            bgColor = 'from-red-50 to-rose-50';
            textColor = 'text-red-800';
            icon = 'fa-exclamation-circle';
            break;
        case 'warning':
            bgColor = 'from-yellow-50 to-orange-50';
            textColor = 'text-yellow-800';
            icon = 'fa-warning';
            break;
        default:
            bgColor = 'from-blue-50 to-indigo-50';
            textColor = 'text-blue-800';
            icon = 'fa-info-circle';
    }
    
    alertDiv.className = `mb-4 p-4 rounded-2xl bg-gradient-to-r ${bgColor} border border-gray-200 shadow-sm flex items-center gap-3 animate-fade-in`;
    alertDiv.innerHTML = `
        <i class="fas ${icon} ${textColor} text-xl"></i>
        <p class="${textColor} font-medium">${escapeHtml(message)}</p>
    `;
    
    const container = document.querySelector('.max-w-7xl');
    if (container) {
        container.insertBefore(alertDiv, container.firstChild);
    }
    
    if (duration > 0) {
        setTimeout(() => {
            alertDiv.style.animation = 'fadeOut 0.5s ease-out forwards';
            setTimeout(() => alertDiv.remove(), 500);
        }, duration);
    }
}

/**
 * Add smooth animations to elements
 */
function addAnimations() {
    // Add fade-in animation to cards
    const cards = document.querySelectorAll('.bg-white\\/80, .bg-gradient-to-');
    cards.forEach((card, index) => {
        card.style.animation = `fadeIn 0.5s ease-out ${index * 0.1}s both`;
    });
}

/**
 * Escape HTML to prevent XSS
 */
function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

/**
 * Format currency
 */
function formatCurrency(value, currency = 'USD') {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: currency,
    }).format(value);
}

/**
 * Format date
 */
function formatDate(date, format = 'short') {
    const options = format === 'long' 
        ? { year: 'numeric', month: 'long', day: 'numeric' }
        : { year: 'numeric', month: 'short', day: 'numeric' };
    
    return new Intl.DateTimeFormat('en-US', options).format(new Date(date));
}

/**
 * Add debounce function for search inputs
 */
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

/**
 * Check if element is in viewport
 */
function isInViewport(element) {
    const rect = element.getBoundingClientRect();
    return (
        rect.top >= 0 &&
        rect.left >= 0 &&
        rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
        rect.right <= (window.innerWidth || document.documentElement.clientWidth)
    );
}

/**
 * Smooth scroll to element
 */
function smoothScrollTo(element) {
    element.scrollIntoView({
        behavior: 'smooth',
        block: 'start'
    });
}

function setupPrinterModals() {
    const openButtons = document.querySelectorAll('[data-modal-open]');
    const closeButtons = document.querySelectorAll('[data-modal-close]');
    const modals = document.querySelectorAll('.modal-backdrop');

    function openModal(modal) {
        if (!modal) {
            return;
        }

        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');

        const firstInput = modal.querySelector('input[name="code"]');
        if (firstInput) {
            setTimeout(() => firstInput.focus(), 50);
        }
    }

    function closeModal(modal) {
        if (!modal) {
            return;
        }

        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    function fillEditForm(modal, printer) {
        const form = modal.querySelector('form');
        if (!form) {
            return;
        }

        form.action = `${window.APP_URL || ''}/printer/edit/${encodeURIComponent(printer.code_token || printer.code)}`;
        ['original_code', 'code', 'name', 'model', 'driver_info', 'monitor_url', 'snmp_community', 'type', 'branch_code', 'location', 'ip', 'status', 'toner_level', 'current_paper_count'].forEach(name => {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) {
                field.value = name === 'original_code' ? printer.code : (printer[name] || '');
            }
        });

        const printActive = form.querySelector('input[type="checkbox"][name="is_print_active"]');
        if (printActive) {
            printActive.checked = String(printer.is_print_active) === '1' || printer.is_print_active === true;
        }
    }

    function showModalErrors(form, errors) {
        const oldError = form.querySelector('.modal-form-errors');
        if (oldError) {
            oldError.remove();
        }

        const box = document.createElement('div');
        box.className = 'modal-form-errors full-span';
        box.innerHTML = `
            <strong>Please Check</strong>
            <ul>${errors.map(error => `<li>${escapeHtml(error)}</li>`).join('')}</ul>
        `;
        form.insertBefore(box, form.firstElementChild);
    }

    function setupModalSubmit(form) {
        form.addEventListener('submit', async event => {
            event.preventDefault();

            if (!validateForm(form)) {
                return;
            }

            const submitButton = form.querySelector('button[type="submit"]');
            if (submitButton) {
                submitButton.disabled = true;
            }

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const result = await response.json();

                if (result.success) {
                    window.location.href = result.redirect || window.location.href;
                    return;
                }

                showModalErrors(form, result.errors || ['Save failed. Please try again.']);
            } catch (error) {
                showModalErrors(form, ['Save failed. Please try again.']);
            } finally {
                if (submitButton) {
                    submitButton.disabled = false;
                }
            }
        });
    }

    function fillBranchForm(modal, branch) {
        const form = modal.querySelector('form');
        if (!form) {
            return;
        }

        form.action = `${window.APP_URL || ''}/branch/edit/${encodeURIComponent(branch.code_token || branch.code)}`;
        ['original_code', 'code', 'name', 'location', 'remark'].forEach(name => {
            const field = form.querySelector(`[name="${name}"]`);
            if (field) {
                field.value = name === 'original_code' ? branch.code : (branch[name] || '');
            }
        });
    }

    openButtons.forEach(button => {
        button.addEventListener('click', () => {
            const modal = document.getElementById(button.dataset.modalOpen);
            if (!modal) {
                return;
            }

            if (button.dataset.editPrinter) {
                try {
                    fillEditForm(modal, JSON.parse(button.dataset.editPrinter));
                } catch (error) {
                    console.error('Could not read printer data', error);
                    return;
                }
            }

            if (button.dataset.editBranch) {
                try {
                    fillBranchForm(modal, JSON.parse(button.dataset.editBranch));
                } catch (error) {
                    console.error('Could not read branch data', error);
                    return;
                }
            }

            openModal(modal);
        });
    });

    closeButtons.forEach(button => {
        button.addEventListener('click', () => {
            closeModal(button.closest('.modal-backdrop'));
        });
    });

    modals.forEach(modal => {
        modal.addEventListener('click', event => {
            if (event.target === modal) {
                closeModal(modal);
            }
        });
    });

    document.querySelectorAll('.modal-printer-form, .modal-branch-form').forEach(setupModalSubmit);

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            document.querySelectorAll('.modal-backdrop.is-open').forEach(closeModal);
        }
    });
}

function setupAttachmentDropdown() {
    const select = document.getElementById('attachment-select');
    const preview = document.getElementById('attachment-preview');
    if (!select || !preview) {
        return;
    }

    select.addEventListener('change', () => {
        const option = select.options[select.selectedIndex];
        const url = option.value;
        if (!url) {
            preview.className = 'attachment-preview is-empty';
            preview.innerHTML = `
                <div class="attachment-empty">
                    <i class="fas fa-image"></i>
                    <span>Select an attachment to preview it here.</span>
                </div>
            `;
            return;
        }

        const type = option.dataset.type || '';
        const name = option.dataset.name || option.textContent.trim();
        const description = option.dataset.description || '';
        const size = option.dataset.size || '';
        const id = option.dataset.id || '';
        const isImage = type.indexOf('image/') === 0;

        preview.className = 'attachment-preview';
        preview.innerHTML = `
            <div class="attachment-preview-body">
                <div class="attachment-media">
                    ${isImage
                        ? `<img src="${url}" alt="${escapeHtml(name)}">`
                        : `<div class="attachment-file-icon"><i class="fas ${type === 'application/pdf' ? 'fa-file-pdf' : 'fa-file'}"></i></div>`}
                </div>
                <div class="attachment-details">
                    <strong>${escapeHtml(name)}</strong>
                    <span>${escapeHtml(type || 'Unknown file type')}${size ? ` - ${escapeHtml(size)}` : ''}</span>
                    ${description ? `<p>${escapeHtml(description)}</p>` : ''}
                    <div class="attachment-actions">
                        <a class="secondary-button" href="${url}" target="_blank" rel="noopener">
                            <i class="fas fa-up-right-from-square"></i>
                            <span>Open</span>
                        </a>
                        <button type="submit" class="secondary-button" name="action" value="set_primary_attachment" onclick="return addAttachmentId(this.form, '${id}')">
                            <i class="fas fa-star"></i>
                            <span>Set Primary</span>
                        </button>
                        <button type="submit" class="secondary-button danger-button" name="action" value="delete_attachment" onclick="return confirmDeleteAttachment(this.form, '${id}')">
                            <i class="fas fa-trash"></i>
                            <span>Delete</span>
                        </button>
                    </div>
                </div>
            </div>
        `;
    });
}

function setupSidebarBranchMenu() {
    const menu = document.querySelector('.sidebar-branch-menu');
    if (!menu) {
        return;
    }

    document.addEventListener('click', (event) => {
        if (!menu.contains(event.target)) {
            menu.removeAttribute('open');
        }
    });
}

function setupMobileNav() {
    const toggle = document.querySelector('[data-mobile-nav-toggle]');
    const nav = document.querySelector('[data-mobile-nav]');
    const closeTargets = document.querySelectorAll('[data-mobile-nav-close]');
    if (!toggle || !nav) {
        return;
    }

    function setOpen(open) {
        document.body.classList.toggle('mobile-nav-open', open);
        nav.classList.toggle('is-open', open);
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    }

    toggle.addEventListener('click', () => {
        setOpen(!nav.classList.contains('is-open'));
    });

    closeTargets.forEach(target => {
        target.addEventListener('click', event => {
            if (target.hasAttribute('href')) {
                return;
            }
            event.preventDefault();
            setOpen(false);
        });
    });

    nav.querySelectorAll('a').forEach(link => {
        link.addEventListener('click', () => setOpen(false));
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            setOpen(false);
        }
    });
}

function addAttachmentId(form, attachmentId) {
    upsertHiddenField(form, 'attachment_id', attachmentId);
    return true;
}

function confirmDeleteAttachment(form, attachmentId) {
    if (!confirm('Delete this attachment?')) {
        return false;
    }
    upsertHiddenField(form, 'attachment_id', attachmentId);
    return true;
}

function upsertHiddenField(form, name, value) {
    let field = form.querySelector(`input[type="hidden"][name="${name}"]`);
    if (!field) {
        field = document.createElement('input');
        field.type = 'hidden';
        field.name = name;
        form.appendChild(field);
    }
    field.value = value;
}

function setupLiveMonitor() {
    const cards = document.querySelectorAll('[data-monitor-card]');
    const pingAll = document.querySelector('[data-ping-all]');
    if (!cards.length && !pingAll) {
        return;
    }

    async function pingPrinter(id, card) {
        const button = card ? card.querySelector('[data-ping-printer]') : null;
        if (button) {
            button.disabled = true;
            button.querySelector('span').textContent = 'Checking...';
        }

        try {
            const body = new FormData();
            body.append('_csrf_token', window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.content || '');
            const response = await fetch(`${window.APP_URL || ''}/printer/ping/${encodeURIComponent(id)}`, {
                method: 'POST',
                body,
                headers: {'X-Requested-With': 'XMLHttpRequest'},
            });
            const result = await response.json();
            if (!result.success) {
                throw new Error((result.errors || ['Check failed.']).join(' '));
            }
            updateMonitorCard(card, result);
        } catch (error) {
            const errorEl = card ? card.querySelector('[data-monitor-error]') : null;
            if (errorEl) {
                errorEl.textContent = error.message || 'Check failed.';
            }
        } finally {
            if (button) {
                button.disabled = false;
                button.querySelector('span').textContent = 'Check';
            }
        }
    }

    function updateMonitorCard(card, result) {
        if (!card) {
            return;
        }
        const status = card.querySelector('[data-monitor-status]');
        const web = card.querySelector('[data-monitor-web]');
        const time = card.querySelector('[data-monitor-time]');
        const error = card.querySelector('[data-monitor-error]');

        if (status) {
            status.textContent = result.status;
            status.className = 'status-pill ' + (result.status === 'Online' ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700');
        }
        if (web) {
            web.textContent = result.is_web_portal_ok ? 'Reachable' : 'Down';
        }
        if (time) {
            time.textContent = `Last check: ${result.checked_at}`;
        }
        if (error) {
            error.textContent = result.error_message || '';
        }
    }

    document.querySelectorAll('[data-ping-printer]').forEach(button => {
        button.addEventListener('click', () => {
            const card = button.closest('[data-monitor-card]');
            pingPrinter(button.dataset.pingPrinter, card);
        });
    });

    if (pingAll) {
        const runPingAll = async () => {
            pingAll.disabled = true;
            const label = pingAll.querySelector('span');
            const oldLabel = label ? label.textContent : '';
            if (label) {
                label.textContent = 'Checking...';
            }
            try {
                const ids = Array.from(document.querySelectorAll('[data-monitor-card]'))
                    .map(card => card.dataset.monitorCard)
                    .filter(Boolean);
                const body = new FormData();
                body.append('_csrf_token', window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.content || '');
                body.append('ids', ids.join(','));

                const response = await fetch(`${window.APP_URL || ''}/printer/ping-selected`, {
                    method: 'POST',
                    body,
                    headers: {'X-Requested-With': 'XMLHttpRequest'},
                });
                const result = await response.json();
                if (result.success && Array.isArray(result.results)) {
                    result.results.forEach(item => {
                        updateMonitorCard(document.querySelector(`[data-monitor-card="${item.request_id || item.printer_id}"]`), item);
                    });
                }
            } finally {
                pingAll.disabled = false;
                if (label) {
                    label.textContent = oldLabel || 'Check All';
                }
            }
        };

        pingAll.addEventListener('click', runPingAll);
    }
}

function setupPrinterStatusRefresh() {
    const statusPills = document.querySelectorAll('[data-printer-status]');
    const refreshButton = document.querySelector('[data-refresh-visible-printers]');
    if (!statusPills.length) {
        return;
    }

    async function refreshStatuses() {
        const ids = Array.from(statusPills)
            .map(pill => pill.dataset.printerStatus)
            .filter(Boolean);
        if (!ids.length) {
            return;
        }

        const body = new FormData();
        body.append('_csrf_token', window.CSRF_TOKEN || document.querySelector('meta[name="csrf-token"]')?.content || '');
        body.append('ids', ids.join(','));

        if (refreshButton) {
            refreshButton.disabled = true;
            const label = refreshButton.querySelector('span');
            if (label) {
                label.textContent = 'Checking...';
            }
        }

        try {
            const response = await fetch(`${window.APP_URL || ''}/printer/ping-selected`, {
                method: 'POST',
                body,
                headers: {'X-Requested-With': 'XMLHttpRequest'},
            });
            const result = await response.json();
            if (!result.success || !Array.isArray(result.results)) {
                return;
            }

            result.results.forEach(item => {
                const pill = document.querySelector(`[data-printer-status="${item.request_id || item.printer_id}"]`);
                if (!pill) {
                    return;
                }
                pill.textContent = item.status;
                pill.className = 'status-pill ' + (item.status === 'Online'
                    ? 'bg-green-100 text-green-700'
                    : 'bg-red-100 text-red-700');
            });
        } catch (error) {
            // Keep the existing visible status if the background check fails.
        } finally {
            if (refreshButton) {
                refreshButton.disabled = false;
                const label = refreshButton.querySelector('span');
                if (label) {
                    label.textContent = 'Refresh Status';
                }
            }
        }
    }

    if (refreshButton) {
        refreshButton.addEventListener('click', refreshStatuses);
    }
}

function setupAccountMenu() {
    const toggle = document.querySelector('[data-account-menu-toggle]');
    const menu = document.querySelector('[data-account-menu]');
    if (!toggle || !menu) {
        return;
    }

    function closeMenu() {
        menu.classList.remove('is-open');
        toggle.classList.remove('is-open');
        toggle.setAttribute('aria-expanded', 'false');
    }

    toggle.addEventListener('click', event => {
        event.stopPropagation();
        const open = menu.classList.toggle('is-open');
        toggle.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    document.addEventListener('click', event => {
        if (!menu.contains(event.target) && !toggle.contains(event.target)) {
            closeMenu();
        }
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closeMenu();
        }
    });
}

function setupProfilePopup() {
    const open = document.querySelector('[data-profile-popup-open]');
    const popup = document.getElementById('profile-popup');
    if (!open || !popup) {
        return;
    }

    const closeButtons = popup.querySelectorAll('[data-profile-popup-close]');

    function openPopup(event) {
        event.preventDefault();
        popup.classList.add('is-open');
        popup.setAttribute('aria-hidden', 'false');
        document.body.classList.add('modal-open');
        const accountMenu = document.querySelector('[data-account-menu]');
        const accountToggle = document.querySelector('[data-account-menu-toggle]');
        if (accountMenu) {
            accountMenu.classList.remove('is-open');
        }
        if (accountToggle) {
            accountToggle.classList.remove('is-open');
            accountToggle.setAttribute('aria-expanded', 'false');
        }
    }

    function closePopup() {
        popup.classList.remove('is-open');
        popup.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }

    open.addEventListener('click', openPopup);
    closeButtons.forEach(button => button.addEventListener('click', closePopup));
    popup.addEventListener('click', event => {
        if (event.target === popup) {
            closePopup();
        }
    });
    document.addEventListener('keydown', event => {
        if (event.key === 'Escape') {
            closePopup();
        }
    });
}

// Add fade-out animation
const style = document.createElement('style');
style.innerHTML = `
    @keyframes fadeOut {
        from {
            opacity: 1;
            transform: translateY(0);
        }
        to {
            opacity: 0;
            transform: translateY(-10px);
        }
    }
    
    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    input.valid {
        border-color: #16a34a !important;
        background-color: #f0fdf4 !important;
    }
    
    input.error {
        border-color: #e11d48 !important;
        background-color: #fff1f2 !important;
    }
`;
document.head.appendChild(style);
