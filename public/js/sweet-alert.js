(() => {
    const show = (message, icon = 'success', title = null) => {
        if (!message || typeof Swal === 'undefined') return;
        Swal.fire({
            icon,
            title: title ?? (icon === 'error' ? 'Periksa kembali' : 'Berhasil'),
            text: String(message),
            confirmButtonColor: '#03359a',
        });
    };

    window.showSweetAlert = show;

    let nativeValidationScheduled = false;
    document.addEventListener('invalid', (event) => {
        event.preventDefault();
        if (nativeValidationScheduled) return;
        nativeValidationScheduled = true;
        queueMicrotask(() => {
            nativeValidationScheduled = false;
            const invalidFields = [...document.querySelectorAll('input:invalid, select:invalid, textarea:invalid')];
            const messages = [...new Set(invalidFields.map((field) => field.validationMessage).filter(Boolean))];
            if (messages.length) show(messages.join('\n'), 'error', 'Validasi gagal');
            invalidFields[0]?.focus();
        });
    }, true);

    let lastValidation = '';
    const showValidation = () => {
        const messages = [...document.querySelectorAll('[data-swal-validation]')]
            .map((element) => {
                const copy = element.cloneNode(true);
                copy.querySelectorAll('.material-symbols-outlined').forEach((icon) => icon.remove());
                return copy.textContent.trim();
            })
            .filter(Boolean);
        const signature = messages.join('\n');
        if (!signature) {
            lastValidation = '';
        } else if (signature !== lastValidation) {
            lastValidation = signature;
            show(signature, 'error', 'Validasi gagal');
        }
    };

    const showNotifications = () => {
        document.querySelectorAll('[data-swal-notification]').forEach((notification) => {
            const message = notification.textContent.trim();
            if (message) {
                notification.textContent = '';
                show(message);
            }
        });
    };

    const scan = () => {
        showValidation();
        showNotifications();
    };

    const showFlash = () => {
        const flash = document.getElementById('sweet-alert-flash');
        const message = flash?.dataset.message;
        if (message) {
            flash.dataset.message = '';
            show(message);
        }
        scan();
    };

    document.addEventListener('DOMContentLoaded', showFlash);
    document.addEventListener('livewire:navigated', showFlash);
    document.addEventListener('livewire:init', () => {
        Livewire.hook('morphed', scan);
    });
    window.addEventListener('show-toast', (event) => show(event.detail?.message));
    window.addEventListener('notify', (event) => show(event.detail?.message));
    window.addEventListener('sweetalert', (event) => {
        const detail = event.detail ?? {};
        show(detail.message, detail.icon ?? 'success', detail.title ?? null);
    });
})();
