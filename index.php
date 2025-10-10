<?php include "koneksi.php"; ?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seven Summits Indonesia</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark fixed-top">
  <div class="container-fluid px-3">
    <a class="navbar-brand d-flex align-items-center" href="#hero">
      <img src="img/logo mendaki.jpg" alt="Logo AdventureID" width="40" height="40" class="me-2">
      AdventureID
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav"
      aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
      <ul class="navbar-nav d-flex align-items-center">
        <li class="nav-item mx-2"><a class="nav-link active" href="#hero">Home</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#seven-summits">Seven Summits</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#grafik">Grafik</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#tips">Tips & Trik</a></li>
        <li class="nav-item mx-2"><a class="nav-link" href="#contact">Kontak</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<header id="hero" class="hero d-flex align-items-center justify-content-center text-center text-white">
  <video autoplay muted loop class="hero-video">
    <source src="img/videoMT.mp4" type="video/mp4">
  </video>
  <div class="hero-content">
    <h1>Seven Summits Indonesia</h1>
    <p>Jelajahi tujuh gunung tertinggi di Indonesia</p>
    <a href="#seven-summits" class="btn btn-warning btn-lg">Lihat Gunung</a>
  </div>
</header>

<!-- Penjelasan -->
<section id="home" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-4">Tentang Seven Summits Indonesia</h2>
    <p class="text-center mx-auto" style="max-width:700px; font-size:1.1rem; line-height:1.7;">
      Seven Summits Indonesia adalah tujuh gunung tertinggi yang ada di tiap pulau utama di Indonesia. 
      Pendakian setiap gunung menawarkan tantangan berbeda, mulai dari hutan tropis, tebing terjal, 
      hingga puncak bersalju atau kaldera luas. 
    </p>
    <p class="text-center mx-auto" style="max-width:700px; font-size:1.1rem; line-height:1.7;">
      Menjelajahi Seven Summits Indonesia membutuhkan persiapan fisik, perlengkapan lengkap, dan pengetahuan tentang jalur pendakian. 
    </p>
  </div>
</section>

<!-- Seven Summits -->
<?php
$gunung = mysqli_query($koneksi, "SELECT * FROM gunung");
?>
<section id="seven-summits" class="py-5 bg-light">
  <div class="container">
    <h2 class="text-center mb-5">Seven Summits Indonesia</h2>
    <div class="row g-4">
<?php while($g = mysqli_fetch_assoc($gunung)) { ?>
      <div class="col-md-4">
        <div class="card h-100">
          <img src="img/<?php echo $g['gambar']; ?>" class="card-img-top" alt="<?php echo $g['judul']; ?>">
          <div class="card-body">
            <h5><?php echo $g['judul']; ?></h5>
            <p><?php echo $g['deskripsi']; ?></p>
            <div class="mt-3 text-center text-muted">
              <small>Cuaca Hari Ini</small>
              <div id="cuaca-<?php echo $g['id']; ?>">Memuat cuaca...</div>
            </div>
          </div>
        </div>
      </div>
<?php } ?>
    </div>
  </div>
</section>

<!-- GRAFIK PENDaki -->
<section id="grafik" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4">Jumlah Pendaki Tahun 2023</h2>
    <canvas id="pendakiChart" width="400" height="200"></canvas>
  </div>
</section>

<!-- Tips & Trik -->
<section id="tips" class="py-5 bg-white">
  <div class="container">
    <h2 class="text-center mb-5">Tips & Trik Mendaki Gunung</h2>
    <div class="row g-4">
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-heart-pulse-fill fs-1 mb-3 text-warning"></i><h5>Persiapkan Fisik</h5><p>Lakukan latihan rutin sebelum pendakian agar stamina cukup.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-droplet-half fs-1 mb-3 text-primary"></i><h5>Jaga Hidrasi</h5><p>Minum air yang cukup saat pendakian untuk menghindari dehidrasi.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-sun fs-1 mb-3 text-warning"></i><h5>Mulai Pagi Hari</h5><p>Pendakian pagi memberi udara segar dan pemandangan indah.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-map fs-1 mb-3 text-success"></i><h5>Kenali Jalur</h5><p>Pelajari peta jalur dan pos pendakian sebelum berangkat.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-cloud-sun fs-1 mb-3 text-info"></i><h5>Cek Cuaca</h5><p>Pastikan cuaca mendukung agar pendakian aman dan nyaman.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-bag fs-1 mb-3 text-danger"></i><h5>Bawa Peralatan Lengkap</h5><p>Gunakan perlengkapan standar seperti jas hujan, senter, dan jaket hangat.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-tree fs-1 mb-3 text-success"></i><h5>Jaga Alam</h5><p>Jangan buang sampah sembarangan, tetap jaga kebersihan alam.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-people-fill fs-1 mb-3 text-primary"></i><h5>Kerja Sama Tim</h5><p>Selalu bantu teman dan jaga komunikasi selama pendakian.</p></div></div>
      <div class="col-md-4"><div class="card p-3 h-100 text-center shadow-sm"><i class="bi bi-emoji-smile-fill fs-1 mb-3 text-warning"></i><h5>Nikmati Perjalanan</h5><p>Jangan terburu-buru, nikmati setiap langkah dan pemandangan.</p></div></div>
    </div>
  </div>
</section>

<!-- Quote -->
<section id="quote-section" style="padding: 40px 0; text-align: center; background: #f8f8f8;">
  <div class="quote-container" style="display: flex; align-items: center; justify-content: center; max-width: 700px; margin: 0 auto;">
    <button id="prev-quote" class="quote-btn">&lt;</button>
    <div id="quote-text" class="quote-text" style="margin: 0 15px; font-size: 20px; font-style: italic; flex: 1; word-wrap: break-word;">
      "Mendaki bukan tentang sampai di puncak, tapi tentang menikmati setiap langkahnya."
    </div>
    <button id="next-quote" class="quote-btn">&gt;</button>
  </div>
</section>

<!-- Kontak -->
<section id="contact" class="py-5">
  <div class="container">
    <h2 class="text-center mb-4 fw-bold text-dark">Hubungi Kami</h2>
    <p class="text-center text-muted mb-5">Ada pertanyaan atau saran? Kirim pesanmu di bawah ini.</p>
    <div class="row g-4 justify-content-center">
      <div class="col-lg-6 col-md-8">
        <div class="p-4 bg-white shadow-sm rounded">
          <form id="contactForm">
            <div class="mb-3">
              <label class="form-label fw-semibold">Nama Lengkap</label>
              <input type="text" name="nama" class="form-control" placeholder="Masukkan nama Anda" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Email</label>
              <input type="email" name="email" class="form-control" placeholder="Masukkan email Anda" required>
            </div>
            <div class="mb-3">
              <label class="form-label fw-semibold">Pesan</label>
              <textarea name="pesan" class="form-control" rows="4" placeholder="Tulis pesan Anda..." required></textarea>
            </div>
            <div class="text-center">
              <button type="submit" class="btn btn-dark px-4">Kirim Pesan</button>
            </div>
          </form>
          <div id="contactMessage" class="text-center mt-3"></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="footer py-4">
  <div class="container text-center">
    <p class="text-light mb-0">&copy; 2025 AdventureID. Semua hak dilindungi.</p>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
// Smooth scroll
document.querySelectorAll('a.nav-link').forEach(anchor=>{
  anchor.addEventListener('click', e=>{
    e.preventDefault();
    document.querySelector(anchor.getAttribute('href')).scrollIntoView({behavior:'smooth'});
  });
});

// Highlight menu saat scroll
const sections = document.querySelectorAll("section,header");
const navLinks = document.querySelectorAll(".nav-link");
window.addEventListener("scroll",()=>{
  let current = "";
  sections.forEach(section=>{
    const sectionTop = section.offsetTop - 100;
    if(window.scrollY >= sectionTop) current = section.getAttribute("id");
  });
  navLinks.forEach(link=>{
    link.classList.remove("active");
    if(link.getAttribute("href").includes(current)) link.classList.add("active");
  });
});

// ==================== GRAFIK PENDAKI ====================
const ctxPendaki = document.getElementById('pendakiChart').getContext('2d');
let pendakiChart = new Chart(ctxPendaki, {
  type: 'bar',
  data: { labels: [], datasets: [{ label: 'Jumlah Pendaki Tahun 2023', data: [], backgroundColor: 'rgba(54, 162, 235, 0.7)', borderColor: 'rgba(54, 162, 235, 1)', borderWidth: 1, borderRadius: 8 }] },
  options: { responsive:true, scales:{ y:{ beginAtZero:true, title:{ display:true, text:'Jumlah Pendaki' } } }, plugins:{ legend:{display:false}, tooltip:{callbacks:{label: context => `${context.parsed.y.toLocaleString()} orang`}}}, animation:{ duration:500, easing:'easeOutBounce' } }
});
function loadPendakiData() {
  fetch('pendaki.php')
    .then(res=>res.json())
    .then(data=>{
      pendakiChart.data.labels = data.map(item=>item.gunung);
      pendakiChart.data.datasets[0].data = data.map(item=>item.jumlah);
      pendakiChart.update();
    })
    .catch(err=>console.error('Gagal memuat data pendaki:',err));
}
loadPendakiData();
setInterval(loadPendakiData,5000);

// ==================== CUACA REALTIME ====================
function loadCuaca(id){
  fetch(`cuaca.php?id=${id}`)
    .then(res=>res.json())
    .then(data=>{
      const cuacaDiv = document.getElementById(`cuaca-${id}`);
      if(!cuacaDiv) return;
      if(data.error){ cuacaDiv.innerHTML = `<small>${data.error}</small>`; return; }
      cuacaDiv.innerHTML = `<img src="https://openweathermap.org/img/wn/${data.icon}@2x.png" style="width:50px;"><br><strong>${data.suhu}°C</strong><br>${data.kondisi}<br>Kelembapan: ${data.kelembapan}%`;
    })
    .catch(err=>{
      const cuacaDiv = document.getElementById(`cuaca-${id}`);
      if(cuacaDiv) cuacaDiv.innerHTML = `<small>Cuaca tidak tersedia</small>`;
    });
}
<?php $gunungJS = mysqli_query($koneksi,"SELECT id FROM gunung"); while($g=mysqli_fetch_assoc($gunungJS)){ echo "loadCuaca({$g['id']});\n"; } ?>
setInterval(()=>{ <?php $gunungJS = mysqli_query($koneksi,"SELECT id FROM gunung"); while($g=mysqli_fetch_assoc($gunungJS)){ echo "loadCuaca({$g['id']});\n"; } ?> },300000);

// ==================== QUOTE ====================
const quotes = [
  "Mendaki bukan tentang sampai di puncak, tapi tentang menikmati setiap langkahnya.",
  "Gunung mengajarkan kita arti kesabaran dan ketekunan.",
  "Setiap langkah kecil membawamu lebih dekat ke puncak impianmu.",
  "Gunung bukan untuk ditaklukkan, tapi untuk dipelajari dan dihormati.",
  "Dalam kesunyian gunung, kita menemukan suara hati sendiri."
];

const quoteText = document.getElementById('quote-text');
let indexQuote = 0;

function tampilkanQuote(i) {
  quoteText.style.opacity = 0; // fade out
  setTimeout(() => {
    quoteText.textContent = quotes[i];
    quoteText.style.opacity = 1; // fade in
  }, 300); // delay agar efek fade terlihat
}

// Tombol navigasi
document.getElementById('next-quote').addEventListener('click', () => {
  indexQuote = (indexQuote + 1) % quotes.length;
  tampilkanQuote(indexQuote);
});
document.getElementById('prev-quote').addEventListener('click', () => {
  indexQuote = (indexQuote - 1 + quotes.length) % quotes.length;
  tampilkanQuote(indexQuote);
});

// Pergantian otomatis setiap 7 detik
setInterval(() => {
  indexQuote = (indexQuote + 1) % quotes.length;
  tampilkanQuote(indexQuote);
}, 7000);

// ==================== AJAX CONTACT ====================
document.addEventListener('DOMContentLoaded', function() {
  const form = document.getElementById('contactForm');
  const msgDiv = document.getElementById('contactMessage');
  form.addEventListener('submit', function(e){
    e.preventDefault();
    const formData = new FormData(this);
    fetch('contact.php', { method:'POST', body:formData })
      .then(res=>res.json())
      .then(data=>{
        if(data.success){ msgDiv.innerHTML=`<span class="text-success">${data.message}</span>`; form.reset(); }
        else{ msgDiv.innerHTML=`<span class="text-danger">${data.message}</span>`; }
      })
      .catch(err=>{ console.error('Error:',err); msgDiv.innerHTML=`<span class="text-danger">Terjadi kesalahan. Coba lagi.</span>`; });
  });
});
</script>

</body>
</html>
