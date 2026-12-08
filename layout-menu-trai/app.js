import { Dropdown, Modal } from 'bootstrap';
import Alpine from 'alpinejs';
window.Alpine = Alpine;
Alpine.start();

document.querySelectorAll('[data-core-show-modal]').forEach((element) => {
    Modal.getOrCreateInstance(element).show();
});

const confirmation = document.getElementById('core-confirm-delete');
if (confirmation) {
    let pendingForm = null;
    let pendingSubmitter = null;
    let approvedForm = null;
    let returnFocus = null;
    const modal = Modal.getOrCreateInstance(confirmation);
    document.addEventListener('submit', (event) => {
        const form = event.target;
        if (!form.matches('[data-core-confirm-delete]')) return;
        if (approvedForm === form) { approvedForm = null; return; }
        event.preventDefault();
        pendingForm = form;
        pendingSubmitter = event.submitter;
        returnFocus = document.activeElement;
        modal.show();
    });
    confirmation.querySelector('[data-core-confirm-submit]').addEventListener('click', () => {
        if (!pendingForm) return;
        const form = pendingForm;
        const submitter = pendingSubmitter;
        pendingForm = null;
        approvedForm = form;
        modal.hide();
        form.requestSubmit(submitter || undefined);
        approvedForm = null;
    });
    confirmation.addEventListener('hidden.bs.modal', () => {
        pendingForm = null;
        pendingSubmitter = null;
        if (returnFocus?.isConnected) returnFocus.focus();
    });
}
