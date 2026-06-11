document.addEventListener('DOMContentLoaded', function() {
    // dijaankan setelah seluruh htl seesai dimuat
    // supaya tidak terjadi error karena elemen belum ada saat script dijalankan
    const passwordToggle = document.querySelector('.password-toggle');
    // mengecek tombol

    if (passwordToggle) {
        passwordToggle.addEventListener('click', function() {
            // Menunggu pengguna mengklik tombol.
            const targetId = passwordToggle.dataset.target;
            // Mengambil ID input password dari atribut data-target pada tombol.
            const passwordInput = document.getElementById(targetId);
            // Mencari elemen input password berdasarkan ID yang diambil.
            if (!passwordInput) {
                return;
            }
            //Kode ini mengecek apakah elemen passwordInput ditemukan atau tidak.

            const isPassword = passwordInput.type === 'password';
            passwordInput.type = isPassword ? 'text' : 'password';
            passwordToggle.textContent = isPassword ? 'Hide' : 'Show';
        });
    }

    const loginFields = document.querySelectorAll('.login-box .form-control');

    loginFields.forEach(function(field) {
        const wrapper = field.closest('.mb-3');

        if (!wrapper) {
            return;
        }

        field.addEventListener('focus', function() {
            wrapper.classList.add('field-active');
        });

        field.addEventListener('blur', function() {
            if (!field.value.trim()) {
                wrapper.classList.remove('field-active');
            }
        });

        if (field.value.trim()) {
            wrapper.classList.add('field-active');
        }
    });

    // print ticket handler (delegated)
    document.addEventListener('click', function(e) {
        if (e.target && e.target.classList && e.target.classList.contains('btn-print-ticket')) {
            window.print();
        }

        if (e.target && e.target.classList && e.target.classList.contains('btn-download-ticket')) {
            const ticketData = e.target.dataset.ticket;
            if (!ticketData) {
                return;
            }

            try {
                const data = JSON.parse(ticketData);
                const content = `Booking Ticket\n` +
                    `Kode: #${data.nama}${data.tanggal}${data.jam}` + `\n` +
                    `Nama: ${data.nama}\n` +
                    `Telepon: ${data.telepon}\n` +
                    `Tanggal: ${data.tanggal}\n` +
                    `Jam: ${data.jam}\n` +
                    `Jumlah Orang: ${data.orang}\n`;

                const blob = new Blob([content], { type: 'text/plain' });
                const url = URL.createObjectURL(blob);
                const link = document.createElement('a');
                link.href = url;
                link.download = `ticket-${data.nama}.txt`;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            } catch (error) {
                console.error('Gagal mengunduh tiket:', error);
            }
        }
    });
});