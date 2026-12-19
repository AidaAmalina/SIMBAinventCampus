/*  JavaScript buat semua halaman */

// Pesan kolom wajib diisi. Kuncinya adalah atribut name pada input.
const PESAN_WAJIB = {
    // form barang
    kondisi_barang: 'Silakan pilih kondisi barang yang dikembalikan.',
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
       const nama = input.name.replace(/\[.*\]$/, '');   // buang bagian [12]
       input.setCustomValidity(PESAN_WAJIB[nama] || 'Kolom ini wajib diisi');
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


// tombol + dan - di kolom jumlah pas mau mengajukan peminjaman
function perbaruiStepper(grup) {
    const input = grup.querySelector('input[type="number"]');
    const nilai = parseInt(input.value || '0', 10);
    const min = parseInt(input.min || '0', 10);
    const max = parseInt(input.max || '9999', 10);

    grup.querySelector('[data-stepper="kurang"]').disabled = nilai <= min;
}

document.addEventListener('click', function (e) {
    const tombol = e.target.closest('button[data-stepper]');
    if (!tombol) return;

    e.preventDefault();

    const grup = tombol.closest('.stepper');
    const input = grup.querySelector('input[type="number"]');

    const min = parseInt(input.getAttribute('min'), 10) || 0;
    const max = parseInt(input.getAttribute('max'), 10) || 0;
    let nilai = parseInt(input.value, 10) || 0;

    if (tombol.dataset.stepper === 'tambah') {
        if (nilai + 1 > max) {
            alert('Stok tidak cukup');
            return;
        }

        nilai++;
    } else if (tombol.dataset.stepper === 'kurang') {
        nilai--;
    }

    input.value = Math.max(nilai, min);
    input.dispatchEvent(new Event('change', { bubbles: true }));

    perbaruiStepper(grup);
});

// ngatur status tombol pas halamannya dibuka
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.stepper').forEach(perbaruiStepper);
});


// tanggal kembali tidak boleh sebelum tanggal pinjam
function sinkronTanggal() {
    const pinjam = document.querySelector('input[name="tanggal_pinjam"]');
    const kembali = document.querySelector('input[name="tanggal_kembali"]');
    if (!pinjam || !kembali || !pinjam.value) return;

    kembali.min = pinjam.value;
    if (kembali.value && kembali.value < pinjam.value) {
        kembali.value = pinjam.value;
    }
}

document.addEventListener('change', function (e) {
    if (e.target.name === 'tanggal_pinjam') sinkronTanggal();
});
document.addEventListener('DOMContentLoaded', sinkronTanggal);

// kalau semua unit hilang, kondisi barang tidak perlu dipilih
document.addEventListener('change', function (e) {
    if (!e.target.name || !e.target.name.startsWith('jumlah_hilang[')) return;

    const baris = e.target.closest('tr');
    const kondisi = baris.querySelector('select[name^="kondisi_barang["]');
    if (!kondisi) return;

    const semuaHilang = parseInt(e.target.value || '0', 10) >= parseInt(e.target.max || '0', 10);
    kondisi.disabled = semuaHilang;
    kondisi.required = !semuaHilang;
    if (semuaHilang) kondisi.value = '';
});

// tombol untuk melihat dan menyembunyikan password
document.addEventListener('click', function (e) {
    const tombol = e.target.closest('.password-toggle, #togglePassword');
    if (!tombol) return;

    const grup = tombol.closest('.password-group');
    if (!grup) return;

    const input = grup.querySelector('input');
    const ikon = tombol.querySelector('i') || document.getElementById('eyeIcon');

    if (!input || !ikon) return;

    input.type = input.type === 'password' ? 'text' : 'password';

    ikon.classList.toggle('bi-eye', input.type === 'password');
    ikon.classList.toggle('bi-eye-slash', input.type === 'text');
});


document.documentElement.classList.add('js-reveal');

document.addEventListener('DOMContentLoaded', function () {

    const elemenReveal = document.querySelectorAll(
        '.reveal, .reveal-left, .reveal-right, .reveal-zoom'
    );

    if (!('IntersectionObserver' in window)) {
        elemenReveal.forEach(function (elemen) {
            elemen.classList.add('is-visible');
        });
        return;
    }

    const observer = new IntersectionObserver(function (entries) {

        entries.forEach(function (entry) {

            if (entry.isIntersecting) {
                // Elemen masuk layar: tampilkan animasi
                entry.target.classList.add('is-visible');

            } else {
                // Elemen keluar layar: reset animasi
                entry.target.classList.remove('is-visible');
            }

        });

    }, {
        threshold: 0.15,
        rootMargin: '0px 0px -50px 0px'
    });

    elemenReveal.forEach(function (elemen) {
        observer.observe(elemen);
    });

    // Validasi ketika tombol login ditekan
    form.addEventListener('submit', function (e) {

        let valid = true;

        if (username.value.trim() === '') {
            usernameError.classList.add('show');
            username.classList.add('input-error');
            valid = false;
        }

        if (password.value.trim() === '') {
            passwordError.classList.add('show');
            password.classList.add('input-error');
            valid = false;
        }

        if (!valid) {
            e.preventDefault();
        }

    });

    // Menghilangkan pesan error username
    username.addEventListener('input', function () {
        if (username.value.trim() !== '') {
            usernameError.classList.remove('show');
            username.classList.remove('input-error');
        }
    });

    // Menghilangkan pesan error password
    password.addEventListener('input', function () {
        if (password.value.trim() !== '') {
            passwordError.classList.remove('show');
            password.classList.remove('input-error');
        }
    });

});