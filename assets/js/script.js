/*  JavaScript buat semua halaman */

// Pesan kolom wajib diisi. Kuncinya adalah atribut name pada input.
const PESAN_WAJIB = {
    // form barang
    tkode: 'Kode barang belum diisi',
    tnama: 'Nama barang belum diisi',
    tkategori: 'Kategori belum diisi',
    tstok: 'Jumlah stok belum diisi',
    tkondisi: 'Silakan pilih kondisi barang',
    // form aturan
    judul: 'Judul aturan belum diisi',
    isi: 'Isi aturan belum diisi',
    // form pengajuan peminjaman
    tanggal_pinjam: 'Silakan isi tanggal mulai peminjaman.',
    tanggal_kembali: 'Silakan isi tanggal pengembalian.',
    keperluan: 'Silakan tuliskan keperluan peminjaman.',
    // login
    username: 'Silakan isi username atau NIM anda.',
    password: 'Silakan isi password akun anda.'
};

// nge ganti pesan bawaan browser kalau kolom belum diisi
document.addEventListener('invalid', function (e) {
    const input = e.target;
    input.setCustomValidity('');

    if (input.validity.valueMissing) {
        input.setCustomValidity(PESAN_WAJIB[input.name] || 'Kolom ini wajib diisi');
    }
}, true);

// pesan nya dihapus pas kolom mulai diisi
['input', 'change'].forEach(function (jenis) {
    document.addEventListener(jenis, function (e) {
        if (e.target.setCustomValidity) {
            e.target.setCustomValidity('');
        }
    });
});

// konfirmasi buat link atau tombol: <a data-konfirmasi="Pesan...">
document.addEventListener('click', function (e) {
    const el = e.target.closest('a[data-konfirmasi], button[data-konfirmasi]');
    if (el && !confirm(el.dataset.konfirmasi)) {
        e.preventDefault();
    }
});

// konfirmasi untuk form: <form data-konfirmasi="Pesan...">
document.addEventListener('submit', function (e) {
    const form = e.target;
    if (form.dataset && form.dataset.konfirmasi && !confirm(form.dataset.konfirmasi)) {
        e.preventDefault();
    }
});

// notif di pojok kanan atas hilang sendiri setelah 4 detik
document.addEventListener('DOMContentLoaded', function () {
    const notif = document.querySelector('.alert-dismissible.position-fixed');
    if (notif) {
        setTimeout(function () {
            notif.remove();
        }, 4000);
    }
});