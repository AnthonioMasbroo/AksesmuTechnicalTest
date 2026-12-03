document.addEventListener('DOMContentLoaded', () => {
    const modal = document.getElementById('delete-modal');

    if (modal) {
        const form = document.getElementById('delete-modal-form');
        const productNameEl = document.getElementById('delete-modal-product-name');
        const cancelBtn = modal.querySelector('[data-modal-cancel]');
        const backdrop = modal.querySelector('[data-modal-backdrop]');

        const closeModal = () => {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        document.querySelectorAll('[data-delete-trigger]').forEach((button) => {
            button.addEventListener('click', () => {
                const url = button.dataset.deleteUrl;
                const name = button.dataset.deleteName;

                if (form && url) {
                    form.setAttribute('action', url);
                }

                if (productNameEl) {
                    productNameEl.textContent = name ? `"${name}"` : 'ini';
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
                cancelBtn?.focus();
            });
        });

        cancelBtn?.addEventListener('click', closeModal);
        backdrop?.addEventListener('click', closeModal);

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });
    }

    document.querySelectorAll('[data-dismiss-alert]').forEach((button) => {
        button.addEventListener('click', () => {
            const targetId = button.dataset.dismissAlert;
            const alertEl = targetId ? document.getElementById(targetId) : null;
            alertEl?.remove();
        });
    });
});
