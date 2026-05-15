function formatRupiah(value) {
    const digits = String(value || '').replace(/\D/g, '');
    if (!digits) return '';
    return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
}

function setupPasswordToggles() {
    document.querySelectorAll('.password-toggle').forEach((btn) => {
        const selector = btn.getAttribute('data-password-target');
        if (!selector) return;
        const input = document.querySelector(selector);
        if (!input) return;

        btn.addEventListener('click', () => {
            const icon = btn.querySelector('i');
            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            btn.setAttribute('aria-label', isPassword ? 'Sembunyikan password' : 'Tampilkan password');

            if (icon) {
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('input.rupiah').forEach((input) => {
        input.value = formatRupiah(input.value);
        input.addEventListener('input', () => {
            const caret = input.selectionStart || 0;
            const before = input.value;
            input.value = formatRupiah(input.value);
            const diff = input.value.length - before.length;
            const nextCaret = Math.max(0, caret + diff);
            input.setSelectionRange(nextCaret, nextCaret);
        });
    });

    setupPasswordToggles();
});
