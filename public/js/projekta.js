(function () {
    'use strict';

    // Tampilkan / sembunyikan kata sandi
    document.querySelectorAll('[data-sandi]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            var input = document.getElementById(tombol.getAttribute('data-sandi'));
            if (!input) return;
            var tampil = input.type === 'password';
            input.type = tampil ? 'text' : 'password';
            tombol.setAttribute('aria-label', tampil ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
            var mata = tombol.querySelector('[data-ikon="mata"]');
            var mataTutup = tombol.querySelector('[data-ikon="mata-tutup"]');
            if (mata && mataTutup) {
                mata.style.display = tampil ? 'none' : '';
                mataTutup.style.display = tampil ? '' : 'none';
            }
        });
    });

    // Hitung mundur masa tunggu setelah batas percobaan login tercapai
    document.querySelectorAll('.pesan-salah').forEach(function (pesan) {
        var cocok = pesan.textContent.match(/Coba lagi dalam (\d+) detik/i);
        if (!cocok) return;

        var sisa = parseInt(cocok[1], 10);
        var form = pesan.closest('form');
        var tombol = form ? form.querySelector('button[type="submit"]') : null;
        var email = form ? form.querySelector('input[name="email"]') : null;
        var sandi = form ? form.querySelector('input[name="password"]') : null;

        function aturForm(aktif) {
            if (tombol) tombol.disabled = aktif;
            if (email) email.readOnly = aktif;
            if (sandi) sandi.readOnly = aktif;
        }

        function perbarui() {
            if (sisa > 0) {
                pesan.textContent = 'Terlalu banyak percobaan gagal. Coba lagi dalam ' + sisa + ' detik.';
                aturForm(true);
                sisa--;
                return true;
            }

            pesan.textContent = 'Masa tunggu selesai. Silakan coba masuk lagi.';
            aturForm(false);
            return false;
        }

        if (perbarui()) {
            var timer = setInterval(function () {
                if (!perbarui()) clearInterval(timer);
            }, 1000);
        }
    });

    // Tampilkan nama berkas setelah memilih foto KTP
    document.querySelectorAll('[data-unggah]').forEach(function (kotak) {
        var input = kotak.querySelector('input[type="file"]');
        var teks = kotak.querySelector('[data-unggah-teks]');
        if (!input || !teks) return;
        var teksAwal = teks.innerHTML;
        input.addEventListener('change', function () {
            if (input.files && input.files.length > 0) {
                teks.innerHTML = 'Berkas dipilih: <strong>' + input.files[0].name + '</strong>';
                kotak.classList.add('nama-terpilih');
            } else {
                teks.innerHTML = teksAwal;
                kotak.classList.remove('nama-terpilih');
            }
        });
    });

    // Rating bintang: tandai semua bintang sampai nilai yang dipilih
    document.querySelectorAll('[data-rating]').forEach(function (grup) {
        var labels = grup.querySelectorAll('label');
        var inputs = grup.querySelectorAll('input');
        function tandai(nilai) {
            labels.forEach(function (label) {
                var bintang = parseInt(label.getAttribute('data-nilai'), 10);
                label.classList.toggle('terisi', bintang <= nilai);
            });
        }
        inputs.forEach(function (input) {
            input.addEventListener('change', function () {
                tandai(parseInt(input.value, 10));
            });
            if (input.checked) tandai(parseInt(input.value, 10));
        });
    });

    // Tombol cetak / unduh PDF laporan
    document.querySelectorAll('[data-cetak]').forEach(function (tombol) {
        tombol.addEventListener('click', function () {
            window.print();
        });
    });

    // Perkiraan total harga sewa pada formulir pemesanan
    document.querySelectorAll('[data-form-pesanan]').forEach(function (form) {
        var harga = parseInt(form.getAttribute('data-harga'), 10) || 0;
        var durasi = form.querySelector('#durasi_hari');
        var keluaran = form.querySelector('[data-total-pesanan]');
        if (!durasi || !keluaran) return;

        function rupiah(angka) {
            return 'Rp ' + Math.round(angka).toString().replace(/\B(?=(\d{3})+(?!\d))/g, '.');
        }

        function perbarui() {
            var hari = parseInt(durasi.value, 10);
            if (!hari || hari < 1) {
                keluaran.textContent = '';
                return;
            }
            keluaran.innerHTML = ' &middot; Total estimasi <strong>' + rupiah(harga * hari) + '</strong>';
        }

        durasi.addEventListener('input', perbarui);
        perbarui();
    });

    // Konfirmasi hapus
    document.querySelectorAll('form[data-konfirmasi]').forEach(function (form) {
        form.addEventListener('submit', function (e) {
            if (!window.confirm(form.getAttribute('data-konfirmasi'))) {
                e.preventDefault();
            }
        });
    });
})();
