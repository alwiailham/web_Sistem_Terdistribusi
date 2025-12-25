<?php
// =============================================
// PROSES PENGAMBILAN DATA DARI API
// =============================================

// Ambil parameter pencarian dari URL (jika ada)
$search = $_GET['search'] ?? '';

// Ambil parameter halaman dari URL, default ke halaman 1
$page   = $_GET['page'] ?? 1;
$page   = max(1, intval($page)); // Pastikan halaman minimal 1

// URL API untuk mengambil data produk
$apiUrl = "http://localhost/terdistribusi/beckend/api.php?action=products&page=$page";

// Tambahkan parameter pencarian jika ada
if (!empty($search)) {
    $apiUrl .= "&search=" . urlencode($search);
}

// =============================================
// AMBIL DATA DARI API
// =============================================

// Ambil response dari API
$response = @file_get_contents($apiUrl);

// Inisialisasi variabel untuk menyimpan data
$errorMessage = '';
$products = [];
$total = 0;
$limit = 10; // Jumlah produk per halaman

// Cek jika koneksi ke API gagal
if ($response === false) {
    $errorMessage = "❌ Gagal terhubung dengan server API.";
} else {
    // Decode response JSON menjadi array PHP
    $data = json_decode($response, true);

    // Cek jika API mengembalikan error
    if (isset($data['error']) && $data['error']) {
        $errorMessage = $data['message'];
    } else {
        // Ambil data produk dan total produk dari response
        $products = $data['products'] ?? [];
        $total    = $data['total'] ?? 0;
    }
}

// Hitung total halaman berdasarkan total produk dan limit per halaman
$totalPages = ceil($total / $limit);
?>

<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <title>Manajemen Produk</title>
        <!-- Load library CSS eksternal -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        <link rel="stylesheet" href="style.css">
    </head>
<body class="bg-light">

<!-- ============================================= -->
<!-- HEADER SECTION -->
<!-- Menampilkan judul dan tombol navigasi -->
<!-- ============================================= -->
<header class="header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <!-- Judul utama aplikasi -->
                <h1><i class="fas fa-boxes me-2"></i>Manajemen Produk</h1>
                <p class="mb-0">Kelola data produk dengan mudah dan efisien</p>
            </div>
            <div class="d-flex align-items-center gap-3">
                <!-- Badge yang menampilkan jumlah total produk -->
                <span class="badge bg-light text-dark fs-6 p-3">
                    <i class="fas fa-cube me-2"></i><?= $total ?> Produk
                </span>
            </div>
        </div>
        
        <div class="d-flex justify-content-between align-items-center">
            <div></div> <!-- Spacer untuk alignment -->
            <!-- Tombol untuk menambah produk baru -->
            <a href="tambah_data.php" class="btn btn-success btn-lg">
                <i class="fas fa-plus me-2"></i>Tambah Produk
            </a>
        </div>
    </div>
</header>

<div class="container py-4">

    <!-- ============================================= -->
    <!-- SEARCH SECTION -->
    <!-- Form pencarian produk -->
    <!-- ============================================= -->
    <div class="search-container">
        <form class="mb-5">
            <div class="input-group">
                <!-- Ikon pencarian -->
                <span class="input-group-text bg-white border-0">
                    <i class="fas fa-search text-muted"></i>
                </span>
                <!-- Input field pencarian -->
                <input type="text" name="search" class="form-control py-3"
                       placeholder="Cari produk berdasarkan nama, kategori, atau brand..."
                       value="<?= htmlspecialchars($search) ?>">
                <!-- Tombol submit pencarian -->
                <button class="btn btn-primary py-3 px-4">
                    <i class="fas fa-search me-2"></i>Cari
                </button>
                <!-- Tombol reset jika sedang dalam mode pencarian -->
                <?php if (!empty($search)): ?>
                    <a href="index.php" class="btn btn-outline-secondary py-3 px-4">
                        <i class="fas fa-times me-2"></i>Reset
                    </a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- ============================================= -->
    <!-- ALERT MESSAGES SECTION -->
    <!-- Menampilkan pesan sukses atau error -->
    <!-- ============================================= -->
    
    <!-- Alert untuk produk berhasil ditambahkan -->
    <?php if (($_GET['status'] ?? '') === 'created'): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Berhasil!</h5>
                    <p class="mb-0">Produk berhasil ditambahkan.</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Alert untuk produk berhasil diperbarui -->
    <?php if (($_GET['status'] ?? '') === 'updated'): ?>
        <div class="alert alert-success alert-custom alert-dismissible fade show" role="alert">
            <div class="d-flex align-items-center">
                <i class="fas fa-check-circle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Berhasil!</h5>
                    <p class="mb-0">Data produk telah berhasil diperbarui.</p>
                </div>
            </div>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <!-- Alert untuk menampilkan error -->
    <?php if (!empty($errorMessage)): ?>
        <div class="alert alert-danger alert-custom">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Terjadi Kesalahan</h5>
                    <p class="mb-0"><?= htmlspecialchars($errorMessage) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- ============================================= -->
    <!-- PRODUCT LIST SECTION -->
    <!-- Menampilkan daftar produk dalam bentuk grid -->
    <!-- ============================================= -->
    <?php if (empty($products) && empty($errorMessage)): ?>
        <!-- Tampilan jika tidak ada produk ditemukan -->
        <div class="text-center py-5 my-5">
            <i class="fas fa-inbox fs-1 text-muted mb-3"></i>
            <h4 class="text-muted mb-3">Tidak ada produk ditemukan</h4>
            <p class="text-muted">Coba gunakan kata kunci pencarian yang berbeda</p>
        </div>
    <?php else: ?>
        <!-- Grid untuk menampilkan produk (3 kolom di desktop) -->
        <div class="row row-cols-1 row-cols-md-2 row-cols-lg-3 g-4 mb-5">
            <?php foreach ($products as $p): ?>
                <div class="col">
                    <!-- Kartu produk individual -->
                    <div class="card card-custom product-card">
                        <!-- Badge diskon jika produk memiliki diskon -->
                        <?php if ($p['discountPercentage'] > 0): ?>
                            <div class="position-absolute top-0 start-0 m-3">
                                <span class="badge bg-danger fs-6 p-2">
                                    -<?= round($p['discountPercentage']) ?>%
                                </span>
                            </div>
                        <?php endif; ?>
                        
                        <!-- Badge rating produk -->
                        <div class="position-absolute top-0 end-0 m-3">
                            <span class="badge bg-warning text-dark fs-6 p-2">
                                <i class="fas fa-star me-1"></i><?= $p['rating'] ?>
                            </span>
                        </div>
                        
                        <!-- Gambar produk -->
                        <div class="product-image-container">
                            <img src="<?= htmlspecialchars($p['thumbnail']) ?>" 
                                 class="card-img-top"
                                 alt="<?= htmlspecialchars($p['title']) ?>"
                                 onerror="this.src='https://via.placeholder.com/300x220?text=No+Image'">
                        </div>
                        
                        <div class="card-body">
                            <!-- Kategori produk -->
                            <div class="product-category mb-2">
                                <?= htmlspecialchars($p['category']) ?>
                            </div>
                            
                            <!-- Judul produk (dipotong jika terlalu panjang) -->
                            <h5 class="card-title fw-bold mb-2">
                                <?= htmlspecialchars(mb_strimwidth($p['title'], 0, 50, '...')) ?>
                            </h5>
                            
                            <!-- Brand produk -->
                            <p class="text-muted small mb-2">
                                <i class="fas fa-tag me-1"></i><?= htmlspecialchars($p['brand']) ?>
                            </p>
                            
                            <!-- Informasi harga dan stok -->
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <!-- Harga setelah diskon -->
                                    <span class="product-price fs-4 fw-bold">
                                        $<?= number_format($p['price'], 2) ?>
                                    </span>
                                    <!-- Harga asli (dengan coretan) jika ada diskon -->
                                    <?php if ($p['discountPercentage'] > 0): ?>
                                        <span class="text-decoration-line-through text-muted ms-2">
                                            $<?= number_format($p['price'] / (1 - $p['discountPercentage']/100), 2) ?>
                                        </span>
                                    <?php endif; ?>
                                </div>
                                <!-- Stok produk -->
                                <div class="text-muted">
                                    <i class="fas fa-box me-1"></i><?= $p['stock'] ?>
                                </div>
                            </div>
                            
                            <!-- Tombol aksi untuk setiap produk -->
                            <div class="product-actions">
                                <!-- Tombol detail -->
                                <a href="detail.php?id=<?= $p['id'] ?>" 
                                   class="btn btn-outline-info btn-sm">
                                    <i class="fas fa-eye me-1"></i>Detail
                                </a>
                                <!-- Tombol edit -->
                                <a href="edit.php?id=<?= $p['id'] ?>" 
                                   class="btn btn-outline-warning btn-sm">
                                    <i class="fas fa-edit me-1"></i>Edit
                                </a>
                                <!-- Tombol hapus -->
                                <button onclick="hapusProduk(<?= $p['id'] ?>)" 
                                        class="btn btn-outline-danger btn-sm">
                                    <i class="fas fa-trash me-1"></i>Hapus
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>

    <!-- ============================================= -->
    <!-- PAGINATION SECTION -->
    <!-- Navigasi halaman untuk produk yang banyak -->
    <!-- ============================================= -->
    <?php if ($totalPages > 1 && empty($errorMessage)): ?>
        <nav class="mt-5 mb-5">
            <ul class="pagination pagination-custom justify-content-center">
                <!-- Tombol halaman sebelumnya -->
                <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= urlencode($search) ?>">
                        <i class="fas fa-chevron-left me-1"></i> Sebelumnya
                    </a>
                </li>
                
                <!-- Daftar nomor halaman -->
                <?php
                $range = 2;
                $startPage = max(1, $page - $range);
                $endPage = min($totalPages, $page + $range);
                
                // Tampilkan halaman pertama jika tidak dalam range
                if ($startPage > 1): ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=1&search=<?= urlencode($search) ?>">1</a>
                    </li>
                    <!-- Tampilkan ellipsis jika ada gap -->
                    <?php if ($startPage > 2): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>
                <?php endif; ?>
                
                <!-- Tampilkan halaman dalam range -->
                <?php for ($i = $startPage; $i <= $endPage; $i++): ?>
                    <li class="page-item <?= $i == $page ? 'active' : '' ?>">
                        <a class="page-link" href="?page=<?= $i ?>&search=<?= urlencode($search) ?>">
                            <?= $i ?>
                        </a>
                    </li>
                <?php endfor; ?>
                
                <!-- Tampilkan halaman terakhir jika tidak dalam range -->
                <?php if ($endPage < $totalPages): ?>
                    <?php if ($endPage < $totalPages - 1): ?>
                        <li class="page-item disabled">
                            <span class="page-link">...</span>
                        </li>
                    <?php endif; ?>
                    <li class="page-item">
                        <a class="page-link" href="?page=<?= $totalPages ?>&search=<?= urlencode($search) ?>">
                            <?= $totalPages ?>
                        </a>
                    </li>
                <?php endif; ?>
                
                <!-- Tombol halaman berikutnya -->
                <li class="page-item <?= $page >= $totalPages ? 'disabled' : '' ?>">
                    <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= urlencode($search) ?>">
                        Berikutnya <i class="fas fa-chevron-right ms-1"></i>
                    </a>
                </li>
            </ul>
        </nav>
    <?php endif; ?>

</div>

<!-- ============================================= -->
<!-- FOOTER SECTION -->
<!-- Informasi hak cipta dan statistik -->
<!-- ============================================= -->
<footer class="footer">
    <div class="container">
        <p class="mb-0">
            <i class="fas fa-cube me-1"></i> Sistem Manajemen Produk &copy; <?= date('Y') ?>
        </p>
        <p class="small text-muted mt-1">
            Menampilkan <?= count($products) ?> dari <?= $total ?> produk
        </p>
    </div>
</footer>

<!-- ============================================= -->
<!-- SCRIPTS SECTION -->
<!-- Load library JavaScript dan kode custom -->
<!-- ============================================= -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
// =============================================
// FUNGSI UNTUK MENGHAPUS PRODUK
// Menggunakan SweetAlert untuk konfirmasi
// =============================================
function hapusProduk(id) {
    Swal.fire({
        title: 'Yakin menghapus produk?',
        text: "Produk yang dihapus tidak dapat dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            // Kirim request DELETE ke API
            fetch('http://localhost/terdistribusi/beckend/api.php?action=delete', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'id=' + id
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    // Tampilkan pesan sukses
                    Swal.fire({
                        icon: 'success',
                        title: 'Terhapus!',
                        text: 'Produk berhasil dihapus.',
                        timer: 1500,
                        showConfirmButton: false
                    }).then(() => {
                        location.reload(); // Reload halaman setelah sukses
                    });
                } else {
                    // Tampilkan pesan error
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal!',
                        text: 'Gagal menghapus produk: ' + (data.message || 'Unknown error')
                    });
                }
            })
            .catch(() => {
                // Tampilkan pesan error jaringan
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'Terjadi kesalahan jaringan'
                });
            });
        }
    });
}

// =============================================
// INISIALISASI SAAT DOKUMEN LOADED
// =============================================
document.addEventListener('DOMContentLoaded', function() {
    // Auto-hide alert setelah 3 detik
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 3000);
    });
    
    // Hapus parameter status dari URL agar tidak muncul saat refresh
    if (window.history.replaceState) {
        const url = new URL(window.location);
        if (url.searchParams.has('status')) {
            url.searchParams.delete('status');
            window.history.replaceState({}, document.title, url.pathname + url.search);
        }
    }
});
</script>

</body>
</html>