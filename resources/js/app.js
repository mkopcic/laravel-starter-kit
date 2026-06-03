import Swal from 'sweetalert2';
import { Toast } from 'bootstrap';

/*
 |--------------------------------------------------------------------------
 | SweetAlert2 — global
 |--------------------------------------------------------------------------
 */
window.Swal = Swal;

/**
 * Global delete confirmation.
 *
 * Add `data-confirm-delete` to any submit button, link or form. Optional
 * `data-confirm-title` and `data-confirm-text` customise the dialog.
 *
 *   <button data-confirm-delete>Delete</button>
 *   <a href="..." data-confirm-delete="Remove this item?">Delete</a>
 */
document.addEventListener('click', (event) => {
    const trigger = event.target.closest('[data-confirm-delete]');

    if (! trigger) {
        return;
    }

    event.preventDefault();
    event.stopPropagation();

    const text = trigger.getAttribute('data-confirm-delete')
        || trigger.getAttribute('data-confirm-text')
        || 'This action cannot be undone.';
    const title = trigger.getAttribute('data-confirm-title') || 'Are you sure?';

    Swal.fire({
        title,
        text,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Yes, delete it',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#d63939',
        cancelButtonColor: '#6c757d',
        buttonsStyling: true,
    }).then((result) => {
        if (! result.isConfirmed) {
            return;
        }

        const form = trigger.tagName === 'FORM' ? trigger : trigger.closest('form');

        if (form) {
            form.submit();
        } else if (trigger.tagName === 'A' && trigger.href) {
            window.location.href = trigger.href;
        }
    });
});

/*
 |--------------------------------------------------------------------------
 | Tabler / Bootstrap toasts — global
 |--------------------------------------------------------------------------
 */
function toastContainer() {
    let container = document.getElementById('toast-container');

    if (! container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'toast-container position-fixed bottom-0 end-0 p-3';
        container.style.zIndex = '1090';
        document.body.appendChild(container);
    }

    return container;
}

/**
 * Show a Tabler-styled toast.
 *
 *   window.showToast('Saved!', 'success')
 *   window.showToast('Something went wrong', 'error', 'Error')
 */
window.showToast = (message, type = 'success', title = null) => {
    const variants = {
        success: 'text-bg-success',
        error: 'text-bg-danger',
        danger: 'text-bg-danger',
        warning: 'text-bg-warning',
        info: 'text-bg-info',
    };

    const element = document.createElement('div');
    element.className = `toast align-items-center border-0 ${variants[type] || variants.success}`;
    element.setAttribute('role', 'alert');
    element.setAttribute('aria-live', 'assertive');
    element.setAttribute('aria-atomic', 'true');
    element.innerHTML = `
        <div class="d-flex">
            <div class="toast-body">${title ? `<strong>${title}</strong><br>` : ''}${message}</div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>`;

    toastContainer().appendChild(element);

    const toast = Toast.getOrCreateInstance(element, { delay: 4500 });
    toast.show();
    element.addEventListener('hidden.bs.toast', () => element.remove());
};

/*
 | Drain any flash toasts queued by Blade before this module loaded.
 */
document.addEventListener('DOMContentLoaded', () => {
    (window.__pendingToasts || []).forEach(({ message, type, title }) => {
        window.showToast(message, type, title);
    });

    window.__pendingToasts = [];
});
