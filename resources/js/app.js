// SMBS - Sistem Manajemen Bank Sampah

/**
 * Mengubah input teks biasa menjadi input berformat Rupiah (pemisah ribuan titik),
 * dengan nilai mentah (angka murni) disimpan di input hidden untuk dikirim ke server.
 *
 * Markup yang dibutuhkan:
 *   <input type="text" id="{displayId}" inputmode="numeric">
 *   <input type="hidden" id="{hiddenId}" name="...">
 */
window.bindRupiahInput = function (displayId, hiddenId) {
    const display = document.getElementById(displayId);
    const hidden = document.getElementById(hiddenId);
    if (!display || !hidden) return;

    function formatFromDigits(raw) {
        const digits = raw.replace(/\D/g, '');
        hidden.value = digits;
        display.value = digits ? Number(digits).toLocaleString('id-ID') : '';
    }

    display.addEventListener('input', () => formatFromDigits(display.value));

    // Nilai awal bisa berupa desimal dari database (mis. "5000.00" pada mode edit),
    // jadi di-parse sebagai angka & dibulatkan dulu sebelum diformat ulang -
    // supaya titik desimalnya tidak ikut kebaca sebagai pemisah ribuan.
    const initialRaw = hidden.value || display.value || '0';
    const initialInt = Math.round(parseFloat(initialRaw) || 0);
    formatFromDigits(String(initialInt));
};
