const modalEl = document.getElementById('modal-ajax');
const modalAjax = bootstrap.Modal.getOrCreateInstance(modalEl);
const modalContent = modalEl.querySelector('.modal-content');
const csrfToken = document.querySelector('meta[name="csrf-token"]').content;

function showError(message) {
    Swal.fire({ icon: 'error', title: 'Gagal', text: message });
}

function showSuccess(message) {
    Swal.fire({ icon: 'success', title: 'Berhasil', text: message, timer: 2000, showConfirmButton: false });
    document.dispatchEvent(new CustomEvent('ajax-crud:saved'));
}

function pesanStatus(status, result) {
    if (status === 404) return 'Data tidak ditemukan.';
    if (status === 419) return 'Sesi sudah berakhir. Muat ulang halaman, lalu coba lagi.';
    return result.message || `Terjadi kesalahan pada server (kode ${status}).`;
}

async function modalAction(url) {
    let response;
    try {
        response = await fetch(url, { headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    } catch (error) {
        return showError('Tidak dapat terhubung ke server.');
    }

    if (!response.ok) {
        return showError(pesanStatus(response.status, {}));
    }

    modalContent.innerHTML = await response.text();

    const form = modalContent.querySelector('form');
    if (form) {
        initAjaxForm(form);
    }
    modalAjax.show();
}

function initAjaxForm(form) {
    $(form).validate({
        errorElement: 'div',
        errorClass: 'invalid-feedback',
        highlight: (element) => element.classList.add('is-invalid'),
        unhighlight: (element) => element.classList.remove('is-invalid'),
        errorPlacement: (error, element) => error.insertAfter(element),
        submitHandler: (validForm) => {
            submitAjaxForm(validForm);
            return false;
        },
    });
}

async function submitAjaxForm(form) {
    clearServerErrors(form);
    const button = form.querySelector('[type="submit"]');
    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form),
        });
        const result = await response.json().catch(() => ({}));

        if (response.ok) {
            modalAjax.hide();
            showSuccess(result.message);
        } else if (response.status === 422) {
            showServerErrors(form, result.errors);
        } else {
            showError(pesanStatus(response.status, result));
        }
    } catch (error) {
        showError('Tidak dapat terhubung ke server.');
    } finally {
        button.disabled = false;
    }
}

function showServerErrors(form, errors = {}) {
    for (const [field, messages] of Object.entries(errors)) {
        const input = form.querySelector(`[name="${field}"]`);
        if (!input) continue;

        input.classList.add('is-invalid');
        const feedback = document.createElement('div');
        feedback.className = 'invalid-feedback server-error';
        feedback.textContent = messages[0];
        input.after(feedback);
    }
}

function clearServerErrors(form) {
    form.querySelectorAll('.server-error').forEach((element) => element.remove());
}

async function deleteAction(button) {
    const { url, name } = button.dataset;

    const konfirmasi = await Swal.fire({
        icon: 'warning',
        title: 'Hapus data?',
        text: `Data "${name}" akan dihapus permanen.`,
        showCancelButton: true,
        confirmButtonText: 'Ya, hapus',
        cancelButtonText: 'Batal',
        confirmButtonColor: '#dc3545',
    });
    if (!konfirmasi.isConfirmed) return;

    try {
        const response = await fetch(url, {
            method: 'DELETE',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': csrfToken,
            },
        });
        const result = await response.json().catch(() => ({}));

        if (response.ok) {
            showSuccess(result.message);
        } else {
            showError(pesanStatus(response.status, result));
        }
    } catch (error) {
        showError('Tidak dapat terhubung ke server.');
    }
}