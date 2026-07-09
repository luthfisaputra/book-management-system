const deleteModal = document.getElementById('deleteModal');

if (deleteModal) {
    deleteModal.addEventListener('show.bs.modal', (event) => {
        const button = event.relatedTarget;
        const id = button.getAttribute('data-id');
        const title = button.getAttribute('data-title');

        document.getElementById('deleteBookTitle').textContent = title;
        document.getElementById('confirmDeleteButton').setAttribute('href', `hapus.php?id=${id}`);
    });
}

document.querySelectorAll('.toast').forEach((toastElement) => {
    const toast = new bootstrap.Toast(toastElement);
    toast.show();
});

document.querySelectorAll('form.app-form').forEach((form) => {
    form.addEventListener('submit', () => {
        const submitButton = form.querySelector('button[type="submit"]');

        if (!submitButton) {
            return;
        }

        const loadingText = submitButton.dataset.loadingText || 'Memproses...';
        submitButton.dataset.originalText = submitButton.innerHTML;
        submitButton.disabled = true;
        submitButton.innerHTML = `<span class="spinner-border spinner-border-sm me-2" aria-hidden="true"></span>${loadingText}`;
    });
});
