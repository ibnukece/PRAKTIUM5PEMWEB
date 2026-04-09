// ==========================
// SCROLL HALUS (optional)
// ==========================
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener('click', function(e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute('href'));
        if (target) {
            target.scrollIntoView({
                behavior: 'smooth'
            });
        }
    });
});


// ==========================
// FORM PEMINJAMAN
// ==========================
function kirimForm(event) {
    event.preventDefault();

    // Ambil data form
    const nama = document.getElementById("nama").value;
    const alat = document.getElementById("alat").value;
    const tanggal = document.getElementById("tanggal").value;
    const lama = document.getElementById("lama").value;

    // Simpan ke localStorage (biar muncul di dashboard)
    localStorage.setItem("nama", nama);
    localStorage.setItem("alat", alat);
    localStorage.setItem("tanggal", tanggal);
    localStorage.setItem("lama", lama);

    // Redirect ke dashboard
    window.location.href = "dashboard.html";
}


// ==========================
// TAMPILKAN DATA DI DASHBOARD
// ==========================
function tampilkanData() {
    const nama = localStorage.getItem("nama");
    const alat = localStorage.getItem("alat");
    const tanggal = localStorage.getItem("tanggal");

    if (nama && alat && tanggal) {
        document.getElementById("dataNama").innerText = nama;
        document.getElementById("dataAlat").innerText = alat;
        document.getElementById("dataTanggal").innerText = tanggal;
    }
}