<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>EXPRESSGO | Logistik Lintas Benua</title>
    <link rel="icon" href="Asset/img/Logo_Web.png" type="image/png"> 
    
    <link rel="stylesheet" href="Style.css">
    <link rel="stylesheet" href="Asset/bootstrap-4.6.2-dist/css/bootstrap.min.css">
    
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;600;800&display=swap" rel="stylesheet">
</head>
<body>
    <header class="navbar navbar-expand-lg navbar-dark fixed-top" id="mainNav">
        <div class="container">
            <a class="navbar-brand" href="#page-top">
                <img src="Asset/img/Logo_Web.png" alt="EXPRESSGO Logo" id="navbar-logo">
                <span class="brand-text">EXPRESSGO</span>
            </a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarResponsive" aria-controls="navbarResponsive" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarResponsive">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item"><a class="nav-link" href="#lacak">Lacak Paket Anda</a></li>
                    <li class="nav-item"><a class="nav-link" href="#ongkir">Kalkulator Ongkir</a></li>
                    <li class="nav-item"><a class="nav-link nav-button" href="#kirim">Kirim Paket Sekarang</a></li>
                    <li class="nav-item"><a class="nav-link" href="#tentang">Tentang Kami</a></li>
                    <li class="nav-item"><a class="nav-link" href="#bantuan">Pusat Bantuan / FAQ</a></li>
                </ul>
            </div>
        </div>
    </header>

    <section class="masthead">
    <video autoplay muted loop playsinline id="hero-video">
        <source src="Asset/img/bg-logistic.mp4" type="video/mp4">
    </video>
    <div class="container d-flex h-100 align-items-center">
        <div class="mx-auto text-center">
            <h1 class="mx-auto my-0 text-uppercase">Logistik Secepat Cahaya</h1>
            <h2 class="text-white-50 mx-auto mt-2 mb-5">Pengiriman Lintas Benua yang Aman dan Terpercaya.</h2>
            <a class="btn btn-primary btn-xl" href="#kirim">Kirim Paket Sekarang</a>
        </div>
    </div>
</section>

<section class="page-section" id="kirim">

<?php
include 'koneksi.php';
$data_servis = mysqli_query($conn, "SELECT * FROM servis");
?>

<div class="container">

    <h2 class="text-center mb-5 text-uppercase" style="color: #FF6600; font-weight: 800;">
        Jenis Delivery
    </h2>

    <form method="POST" action="simpan_paket.php">

        <!-- SIMPAN SERVIS -->
        <input type="hidden" name="servis_id" id="servis_id">

        <div class="row text-center">

        <?php if($data_servis && mysqli_num_rows($data_servis) > 0): ?>
<?php while($s = mysqli_fetch_assoc($data_servis)): ?>

            <div class="col-lg-4 col-md-6 mb-4">
                <a href="javascript:void(0);" 
                   class="feature-item p-4 d-block pilih-servis"
                   data-id="<?= $s['id']; ?>">

                    <?php if($s['nama_servis'] == "Kargo"): ?>
                        <img class="img-fluid mb-4 delivery-icon" src="Asset/img/Paket_Kargo.jpeg">
                    <?php elseif($s['nama_servis'] == "Reguler"): ?>
                        <img class="img-fluid mb-4 delivery-icon" src="Asset/img/Paket_Reguler.jpeg">
                    <?php else: ?>
                        <img class="img-fluid mb-4 delivery-icon" src="Asset/img/Paket_Sameday.jpeg">
                    <?php endif; ?>

                    <h3 class="h4 mb-2"><?= $s['nama_servis']; ?></h3>
                    <p class="text-white-50"><?= $s['deskripsi']; ?></p>
                    <small class="text-warning"><?= $s['estimasi']; ?></small>
                </a>
            </div>

            <?php endwhile; ?>
<?php else: ?>
    <p class="text-center text-white">Data layanan belum tersedia.</p>
<?php endif; ?>

        </div>

        <div class="mt-4">
    <form action="proses_kirim.php" method="POST" id="formKirim">
        <input type="hidden" name="jenis_delivery" id="selectedDelivery" value="Kargo">
        
        <div class="form-group">
            <input type="text" name="nama_pengirim" class="form-control mb-2" placeholder="Nama Pengirim" required>
        </div>
        
        <div class="form-group">
            <textarea name="alamat_tujuan" class="form-control mb-2" placeholder="Alamat Tujuan" required></textarea>
        </div>
        
        <div class="form-group">
            <input type="number" name="berat" class="form-control mb-3" placeholder="Berat (kg)" required>
        </div>

        <button type="submit" class="btn btn-primary btn-xl w-100">
            KIRIM PAKET
        </button>
    </form>
</div>

<script>
// Script to update the hidden input when a user clicks a delivery card
// Ensure your delivery cards have the class "delivery-card"
document.querySelectorAll('.delivery-card').forEach(card => {
    card.addEventListener('click', function() {
        // Update the hidden input value
        const type = this.querySelector('h3').innerText; 
        document.getElementById('selectedDelivery').value = type;

        // Visual feedback: Highlight selected card
        document.querySelectorAll('.delivery-card').forEach(c => c.style.border = "none");
        this.style.border = "2px solid #FF6600";
    });
});
</script>
        </div>

    </form>

</div>
</section>




    </section>
    <section class="page-section py-5" id="lacak" style="background-color: #0A192F;">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="text-uppercase" style="color: #FF6600; font-weight: 800; letter-spacing: 2px;">Lacak Paket Anda</h2>
            <p class="text-white-50 mx-auto" style="max-width: 800px;">
                Masukkan nomor resi pengiriman Anda untuk melihat status terkini paket secara real-time.
            </p>
        </div>
        
        <div class="row justify-content-center">
            <div class="col-md-11 col-lg-10">
                <form action="cek_resi.php" method="GET">
                    <div class="input-group mb-3 shadow-lg" style="height: 70px;">
                        <input type="text" 
                               name="no_resi" 
                               class="form-control form-control-lg" 
                               placeholder="Masukkan Nomor Resi Anda (Contoh: EXP-A1B2C3D4)" 
                               style="background: rgba(255,255,255,0.05); 
                                      border: 2px solid #FF6600; 
                                      color: white; 
                                      border-radius: 15px 0 0 15px; 
                                      height: 100%; 
                                      padding-left: 30px;
                                      font-size: 1.2rem;" 
                               required>
                        
                        <div class="input-group-append">
                            <button type="submit" 
                                    class="btn btn-primary btn-lg" 
                                    style="border-radius: 0 15px 15px 0; 
                                           background-color: #FF6600; 
                                           border: none; 
                                           padding: 0 50px; 
                                           font-weight: bold; 
                                           font-size: 1.1rem;
                                           text-transform: uppercase;
                                           transition: 0.3s;">
                                Lacak Sekarang
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

                <div id="trackingResult" class="mt-4 p-4 text-center" style="display: none; background-color: rgba(255, 255, 255, 0.05); border-radius: 10px; border: 1px dashed #4FFFB0;">
                    </div>
            </div>
        </div>
    </div>
</section>
            <section class="page-section" id="ongkir">
                <div class="container">
                    <h2 class="text-center mb-5 text-uppercase" style="color: #FF6600; font-weight: 800;">
                        Kalkulator Ongkir EXPRESSGO
                    </h2>
                    <p class="text-center text-white-50 mx-auto mb-5" style="max-width: 600px;">
                        Dapatkan estimasi biaya pengiriman lintas benua Anda secara instan dan transparan.
                    </p>
                    
                    <div class="row justify-content-center align-items-center">
                        
                        <div class="col-lg-6 mb-4 mb-lg-0">
                            <div class="p-4" style="background-color: #0A192F; border-radius: 10px; border: 1px solid rgba(255, 102, 0, 0.3);">
                            <form id="shippingCalculatorForm" action="hitung_ongkir.php" method="POST">
    <div class="form-row">
        <div class="form-group col-md-6">
            <label for="originCity">Kota Asal</label>
            <input type="text" name="asal" class="form-control custom-input" placeholder="Contoh: Jakarta" required>
        </div>
        <div class="form-group col-md-6">
            <label for="destinationCity">Kota Tujuan</label>
            <input type="text" name="tujuan" class="form-control custom-input" placeholder="Contoh: New York" required>
        </div>
    </div>
    <div class="form-row">
        <div class="form-group col-md-4">
            <label for="weight">Berat Paket (Kg)</label>
            <input type="number" name="berat" class="form-control custom-input" placeholder="Maks 20kg" min="1" max="20" required>
        </div>
        <div class="form-group col-md-4">
            <label>Dimensi (cm)</label>
            <input type="text" class="form-control custom-input" placeholder="30x20x10">
        </div>
        <div class="form-group col-md-4">
            <label for="serviceType">Jenis Layanan</label>
            <select name="layanan" class="form-control custom-input" required>
                <option value="domestik">Domestik (Indonesia)</option>
                <option value="internasional">Internasional</option>
            </select>
        </div>
    </div>
    <div class="text-center mt-4">
        <button type="submit" class="btn btn-primary btn-xl">
            Hitung Biaya Sekarang
        </button>
    </div>
</form>
                                <div id="costResult" class="mt-4 p-3 text-center" style="display: none; background-color: rgba(255, 102, 0, 0.1); border: 1px dashed #FF6600; border-radius: 5px;">
                                </div>
                            </div>
                        </div>
        
                        <div class="col-lg-4 offset-lg-1 d-none d-lg-block text-center">
                            <img class="img-fluid rounded-lg" src="Asset/img/Kalkulator_Ongkir 2.jpg" alt="Ilustrasi Kalkulator dan Pengiriman Global" style="border: 2px solid #FF6600; max-height: 400px; box-shadow: 0 0 20px rgba(255, 102, 0, 0.5);">
                        </div>
        
                    </div>
                    
                </div>
            </section>
            <section class="page-section" id="tentang">
                <div class="container">
                    <div class="row align-items-center">
                        
                        <div class="col-lg-6 mb-5 mb-lg-0">
                            <h2 class="text-uppercase" style="color: #FF6600; font-weight: 800;">
                                Tentang EXPRESSGO
                            </h2>
                            <h3 class="h4 mb-4 text-white-50">
                                Kami menghubungkan dunia dengan kecepatan cahaya.
                            </h3>
                            <p class="lead">
                                Didirikan dengan visi untuk menaklukkan tantangan logistik lintas benua, EXPRESSGO telah menjadi mitra terpercaya bagi bisnis dan individu yang membutuhkan kecepatan, keamanan, dan transparansi dalam setiap pengiriman.
                            </p>
                            <a class="btn btn-primary mt-3" href="#bantuan">Hubungi Tim Kami</a>
                        </div>
                        
                        <div class="col-lg-6 d-flex justify-content-center">
                            <div id="delivery-stats-chart" class="p-4 w-100" style="background-color: #0d2140; border-radius: 10px; border: 2px solid #FF6600; min-height: 400px; box-shadow: 0 0 20px rgba(255, 102, 0, 0.5);">
                                <h4 class="text-center mb-4" style="color: #FFFFFF;">
                                    Grafik Peningkatan Volume Pengiriman Tahunan 🚀
                                </h4>
                                <canvas id="deliveryChart" style="max-height: 300px;"></canvas>
                            </div>
                        </div>
                        </div>
                </div>
            </section>
    <section class="page-section" id="bantuan">
        <div class="container">
            <h2 class="text-center mb-5 text-uppercase" style="color: #FF6600; font-weight: 800;">
                Pusat Bantuan & FAQ
            </h2>
            <p class="text-center text-white-50 mx-auto mb-5" style="max-width: 800px;">
                Temukan jawaban cepat atas pertanyaan yang sering diajukan mengenai layanan, pelacakan, dan biaya pengiriman EXPRESSGO.
            </p>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div id="faqAccordion">

                        <div class="card custom-faq-card">
                            <div class="card-header" id="headingOne">
                                <h5 class="mb-0">
                                    <button class="btn btn-link" data-toggle="collapse" data-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        Bagaimana cara melacak paket saya?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseOne" class="collapse show" aria-labelledby="headingOne" data-parent="#faqAccordion">
                                <div class="card-body text-white-50">
                                    Anda dapat melacak paket dengan memasukkan Nomor Resi pada kolom "Lacak Paket Anda" yang tersedia di bagian atas halaman utama. Status paket Anda akan diperbarui secara real-time menggunakan teknologi pelacakan satelit kami.
                                </div>
                            </div>
                        </div>

                        <div class="card custom-faq-card">
                            <div class="card-header" id="headingTwo">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Berapa perkiraan waktu pengiriman untuk layanan lintas benua?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#faqAccordion">
                                <div class="card-body text-white-50">
                                    Layanan Kargo Udara Ekspres kami umumnya membutuhkan waktu 3-7 hari kerja tergantung tujuan dan proses bea cukai. Anda dapat menggunakan Kalkulator Ongkir untuk melihat estimasi waktu yang lebih spesifik.
                                </div>
                            </div>
                        </div>

                        <div class="card custom-faq-card">
                            <div class="card-header" id="headingThree">
                                <h5 class="mb-0">
                                    <button class="btn btn-link collapsed" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
                                        Apakah paket saya dilindungi asuransi?
                                    </button>
                                </h5>
                            </div>
                            <div id="collapseThree" class="collapse" aria-labelledby="headingThree" data-parent="#faqAccordion">
                                <div class="card-body text-white-50">
                                    Ya, semua pengiriman lintas benua EXPRESSGO secara otomatis mendapatkan perlindungan asuransi standar. Opsi **asuransi tambahan** dengan nilai yang lebih tinggi tersedia saat Anda melakukan pemesanan paket.
                                </div>
                            </div>
                        </div>
                        
                        <div class="text-center mt-5 p-4" style="border: 1px dashed #FF6600; border-radius: 10px;">
    <h4 class="h5" style="color: #FFFFFF;">Butuh bantuan lebih lanjut?</h4>
    <p class="text-white-50">Hubungi tim Customer Service kami 24/7.</p>
    
    <form action="simpan_bantuan.php" method="POST" class="mt-3">
        <input type="email" name="email_user" class="form-control mb-2 mx-auto" style="max-width: 400px;" placeholder="Nama" required>
        <textarea name="pesan_user" class="form-control mb-3 mx-auto" style="max-width: 400px;" placeholder="Tulis pesan Anda di sini..." required></textarea>
        <button type="submit" class="btn btn-primary">Kirim Pesan ke Customer Service</button>
    </form>
</div>
                    </div>
                </div>
            </div>
            <section>
 
            </section>

            <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous"></script>

            <script src="Asset/bootstrap-4.6.2-dist/js/bootstrap.bundle.min.js"></script>
            <script src="https://cdn.jsdelivr.net/npm/chart.js@3.7.1/dist/chart.min.js"></script>
            
            <script>

document.addEventListener('DOMContentLoaded', function() {

    // =======================================================
    // >>>  INISIALISASI CHART.JS <<<
    // =======================================================
    
    <?php
$stat = mysqli_query($conn, "SELECT tahun, volume FROM statistik_pengiriman ORDER BY tahun ASC");
$labels = [];
$values = [];
while($row = mysqli_fetch_assoc($stat)) {
    $labels[] = $row['tahun'];
    $values[] = $row['volume'];
}
?>

const ctx = document.getElementById('deliveryChart');
    if (ctx) {
        new Chart(ctx, {
            type: 'bar', 
            data: {
                labels: <?= json_encode($labels); ?>,
                datasets: [{
                    label: 'Volume Pengiriman (x 1000)',
                    data: <?= json_encode($values); ?>,
                    backgroundColor: 'rgba(255, 102, 0, 0.8)', // Warna Oranye EXPRESSGO
                    borderColor: '#FF6600',
                    borderWidth: 1,
                    borderRadius: 5,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        labels: {
                            color: 'rgba(255, 255, 255, 0.9)'
                        }
                    },
                    title: {
                        display: false,
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    },
                    x: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.1)'
                        },
                        ticks: {
                            color: 'rgba(255, 255, 255, 0.7)'
                        }
                    }
                }
            }
        });
    }
    
});
                // Fungsi untuk mendapatkan tinggi header (digunakan untuk offset scroll)
                function getHeaderHeight() {
                    const navbar = document.getElementById('mainNav');
                    // Mengembalikan tinggi navbar atau default 70px
                    return navbar ? navbar.offsetHeight : 70;
                }
                
                // =======================================================
                // >>> SCROLLSPY (UPDATE ACTIVE NAV) <<<
                // =======================================================
                function updateActiveNav() {
                    const scrollPos = window.pageYOffset;
                    const headerHeight = getHeaderHeight();
                    const navItems = document.querySelectorAll('#mainNav .nav-item');
                    
                    // Target semua elemen section yang memiliki ID
                    const sections = document.querySelectorAll('section[id]'); 
            
                    // 1. Non-aktifkan semua item navigasi terlebih dahulu
                    navItems.forEach(item => {
                        item.classList.remove('active');
                    });
            
                    // 2. Loop mundur melalui section untuk menemukan yang paling atas di viewport
                    // Looping mundur lebih efisien untuk scrollspy
                    for (let i = sections.length - 1; i >= 0; i--) {
                        const currentSection = sections[i];
                        const sectionTop = currentSection.offsetTop;
            
                        // Logika Scrollspy: Jika posisi scroll melewati bagian atas section
                        
                        if (scrollPos >= sectionTop - headerHeight - 20) {
                            const targetId = currentSection.getAttribute('id');
                            
                            const correspondingLink = document.querySelector(`#mainNav a[href="#${targetId}"]`);
            
                            if (correspondingLink) {
                                
                                const parentNavItem = correspondingLink.closest('.nav-item');
                                if (parentNavItem) {
                                    parentNavItem.classList.add('active');
                                }
                            }
                            
                            // Setelah menemukan section yang aktif, hentikan loop
                            break;
                        }
                    }
                }
            
                document.addEventListener('DOMContentLoaded', function() {
                    const navLinks = document.querySelectorAll('a.nav-link[href*="#"]:not([href="#"]), a.btn-primary.btn-xl[href*="#"]:not([href="#"])');
                    
                    // Tambahkan event listener untuk scroll
                    window.addEventListener('scroll', updateActiveNav);
                    
                    // Panggil pertama kali untuk mengaktifkan link saat halaman dimuat 
                    updateActiveNav();
                    
                    navLinks.forEach(link => {
                        link.addEventListener('click', function (e) {
                            const href = this.getAttribute('href');
                            const target = document.querySelector(href);
                            
                            if (target) {
                                e.preventDefault();
                                
                                // Logika Click: Tetap pertahankan aktivasi instan saat klik
                                const parentNavListItem = this.closest('.nav-item');
                                if (parentNavListItem) {
                                    document.querySelectorAll('#mainNav .nav-item').forEach(item => {
                                        item.classList.remove('active');
                                    });
                                    parentNavListItem.classList.add('active');
                                }
                                
                                // Scroll Logic
                                const top = target.getBoundingClientRect().top + window.pageYOffset - getHeaderHeight() - 8;
                                
                                window.scrollTo({ 
                                    top: Math.max(0, top),
                                    behavior: 'smooth' 
                                });
                                
                                // Perbarui URL tanpa memicu loncatan
                                history.replaceState(null, '', href);
                                
                                // Logika menutup menu saat mode mobile
                                if (window.innerWidth < 992) {
                                    $('#navbarResponsive').collapse('hide');
                                }
                            }
                        });
                    });
                });
                // ... (Kode JavaScript sebelumnya) ...

document.addEventListener('DOMContentLoaded', function() {
    // ... (Logika ScrollSpy dan Smooth Scroll) ...

    // =======================================================
    // >>> FUNGSI UNTUK MENAMPILKAN FORMULIR <<<
    // =======================================================
    const featureItems = document.querySelectorAll('#kirim .feature-item');
    const formSection = document.getElementById('form-pengiriman');
    const deliveryTitleSpan = document.getElementById('delivery-type-title');
    const serviceTypeInput = document.getElementById('serviceType');
    
    
    if (formSection && featureItems.length > 0) {
        
        featureItems.forEach(item => {
            item.addEventListener('click', function() {
                // 1. Ambil data pengiriman dari atribut item
                const serviceName = this.getAttribute('data-service-name') || 'Layanan Reguler';
                const serviceValue = this.getAttribute('data-service-value') || 'REG';
                
                // 2. Isi hidden input dan judul formulir
                deliveryTitleSpan.textContent = `(${serviceName})`;
                serviceTypeInput.value = serviceValue;

                // 3. Tampilkan section formulir
                formSection.style.display = 'block';
                
                // 4. Lakukan smooth scroll ke formulir
                const targetTop = formSection.offsetTop - getHeaderHeight() - 15;
                
                window.scrollTo({ 
                    top: Math.max(0, targetTop),
                    behavior: 'smooth' 
                });
            });
        });
    }

});
            </script>
            <script>
document.querySelectorAll('.pilih-servis').forEach(item => {
    item.addEventListener('click', function() {
        
        let id = this.getAttribute('data-id');

        document.getElementById('servis_id').value = id;

        // reset tampilan
        document.querySelectorAll('.pilih-servis').forEach(el => {
            el.style.border = "none";
        });

        // highlight pilihan
        this.style.border = "2px solid orange";
    });
});

// VALIDASI
document.querySelector("form").addEventListener("submit", function(e) {
    let servis = document.getElementById("servis_id").value;
    if (servis === "") {
        alert("Pilih jenis delivery terlebih dahulu!");
        e.preventDefault();
    }
});
</script>
<script>
document.querySelectorAll('.delivery-card').forEach(card => {
    card.addEventListener('click', function() {
        const type = this.querySelector('h3').innerText; 
        document.getElementById('selectedDelivery').value = type;
        
        // Add visual highlight
        document.querySelectorAll('.delivery-card').forEach(c => c.style.border = "none");
        this.style.border = "2px solid #FF6600";
    });
});
</script>
 </body>
</html>