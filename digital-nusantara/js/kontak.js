document.addEventListener("DOMContentLoaded", function () {
    // 1. Ambil elemen form dan tombol
    const formKontak = document.getElementById("formKontak");
    const tombolSubmit = document.getElementById("btnSubmit");

    // 2. PAGAR PENGAMAN (PENTING!)
    // Jika formKontak tidak ada di halaman ini, script akan berhenti di sini tanpa error.
    if (!formKontak) {
        return; 
    }

    // 3. Logika hanya berjalan jika form ditemukan
    console.log("Kontak UI: Sistem formulir siap. ✅");

    formKontak.addEventListener("submit", function (e) {
        e.preventDefault();

        // Safety check untuk tombol agar tidak error saat diakses
        if (!tombolSubmit) return;

        const teksAsli = tombolSubmit.innerHTML;
        tombolSubmit.innerHTML = '<span class="spinner-border spinner-border-sm"></span> Mengirim...';
        tombolSubmit.disabled = true;

        const dataForm = new FormData(formKontak);

        fetch("proses_kontak.php", {
            method: "POST",
            body: dataForm
        })
        .then(response => {
            if (!response.ok) throw new Error('Respon server bermasalah');
            return response.json();
        })
        .then(hasil => {
            if (hasil.status === "success") {
                Swal.fire({
                    title: 'Berhasil!',
                    text: hasil.pesan,
                    icon: 'success',
                    confirmButtonColor: '#0d6efd'
                });
                formKontak.reset();
            } else {
                Swal.fire({
                    title: 'Gagal!',
                    text: hasil.pesan,
                    icon: 'error',
                    confirmButtonColor: '#dc3545'
                });
            }
        })
        .catch(error => {
            console.error("Gagal mengirim:", error);
            Swal.fire('Error!', 'Terjadi gangguan koneksi.', 'error');
        })
        .finally(() => {
            tombolSubmit.innerHTML = teksAsli;
            tombolSubmit.disabled = false;
        });
    });
});