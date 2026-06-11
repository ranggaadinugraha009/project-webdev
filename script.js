document.addEventListener("DOMContentLoaded", function () {
    
    // 1. Validasi Form Pengaduan Interaktif (Sisi Klien)
    const formPengaduan = document.querySelector(".form-pengaduan");
    
    if (formPengaduan) {
        formPengaduan.addEventListener("submit", function (e) {
            let isValid = true;
            const inputs = formPengaduan.querySelectorAll("[required]");
            
            inputs.forEach(input => {
                // Cari atau buat elemen pesan error di bawah input
                let errorSpan = input.nextElementSibling;
                if (!errorSpan || !errorSpan.classList.contains("error-message")) {
                    errorSpan = document.createElement("span");
                    errorSpan.classList.add("error-message");
                    input.parentNode.insertBefore(errorSpan, input.nextSibling);
                }

                if (input.value.trim() === "") {
                    isValid = false;
                    input.style.borderColor = "#ef4444";
                    errorSpan.textContent = "Kolom ini wajib diisi oleh pelapor!";
                    errorSpan.style.display = "block";
                } else {
                    input.style.borderColor = "#e2e8f0";
                    errorSpan.style.display = "none";
                }
            });

            if (!isValid) {
                e.preventDefault(); // Menghentikan pengiriman form jika ada data kosong
                alert("Mohon lengkapi semua kolom laporan terlebih dahulu.");
            }
        });
    }

    // 2. Interaksi Efek Hover Baris Tabel Dinamis
    const tableRows = document.querySelectorAll("tbody tr");
    tableRows.forEach(row => {
        row.addEventListener("mouseenter", function() {
            this.style.transform = "scale(1.002)";
            this.style.transition = "transform 0.1s ease";
        });
        row.addEventListener("mouseleave", function() {
            this.style.transform = "scale(1)";
        });
    });
});

// 3. Fungsi Konfirmasi Hapus Data dengan Dialog Kustom browser
function konfirmasiHapus(id, judul) {
    const tanya = confirm(`Apakah Anda yakin akan menghapus pengaduan tentang: "${judul}"?\nTindakan ini permanen dan akan menghapusnya dari pusat data kota.`);
    if (tanya) {
        window.location.href = `index.php?hapus=${id}`;
    }
}