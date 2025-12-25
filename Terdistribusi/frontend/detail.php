<?php
$id = $_GET['id'] ?? 0;

if (!$id) {
    die("ID produk tidak valid");
}

$apiUrl = "http://localhost/terdistribusi/beckend/api.php?action=detail&id=" . intval($id);

// Ambil response API
$response = @file_get_contents($apiUrl);

if ($response === false) {
    die("Gagal menghubungi API");
}

// Decode JSON
$product = json_decode($response, true);

// Validasi data
if (!$product || isset($product['error'])) {
    die("Data produk tidak ditemukan");
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <!-- Tambahkan di bagian <head> -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="style.css">
    <meta charset="UTF-8">
    <title>Detail Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">

    <!-- Ganti bagian konten -->
<div class="container py-5">
    <a href="index.php" class="back-btn mb-4">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
    </a>

    <div class="detail-header mb-4">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h1 class="display-5 fw-bold mb-2"><?= htmlspecialchars($product['title']) ?></h1>
                <div class="d-flex flex-wrap gap-3 mb-3">
                    <span class="badge bg-primary fs-6 p-2">
                        <i class="fas fa-tag me-1"></i><?= htmlspecialchars($product['category']) ?>
                    </span>
                    <span class="badge bg-success fs-6 p-2">
                        <i class="fas fa-box me-1"></i>Stok: <?= $product['stock'] ?>
                    </span>
                    <?php if ($product['rating'] > 4): ?>
                        <span class="badge bg-warning text-dark fs-6 p-2">
                            <i class="fas fa-star me-1"></i>Top Rated
                        </span>
                    <?php endif; ?>
                </div>
            </div>
            <div class="col-md-4 text-md-end">
                <div class="display-4 fw-bold text-primary">
                    $<?= number_format($product['price'], 2) ?>
                </div>
                <?php if ($product['discountPercentage'] > 0): ?>
                    <div class="text-decoration-line-through text-muted fs-5">
                        $<?= number_format($product['price'] / (1 - $product['discountPercentage']/100), 2) ?>
                    </div>
                    <span class="badge bg-danger fs-6 p-2 mt-2">
                        Hemat <?= round($product['discountPercentage']) ?>%
                    </span>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="row mb-5">
        <div class="col-lg-6 mb-4">
            <img src="<?= htmlspecialchars($product['thumbnail']) ?>" 
                 class="detail-image w-100"
                 alt="<?= htmlspecialchars($product['title']) ?>"
                 onerror="this.src='https://via.placeholder.com/600x400?text=No+Image'">
        </div>
        <div class="col-lg-6">
            <div class="detail-info h-100">
                <h4 class="fw-bold mb-4">Deskripsi Produk</h4>
                <p class="mb-4"><?= htmlspecialchars($product['description']) ?></p>
                
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Brand</span>
                            <span class="info-value fw-bold"><?= htmlspecialchars($product['brand']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">SKU</span>
                            <span class="info-value"><?= htmlspecialchars($product['sku']) ?></span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Berat</span>
                            <span class="info-value"><?= $product['weight'] ?> kg</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="info-item">
                            <span class="info-label">Rating</span>
                            <span class="info-value">
                                <span class="rating-stars">
                                    <?php 
                                    $fullStars = floor($product['rating']);
                                    $halfStar = ($product['rating'] - $fullStars) >= 0.5;
                                    
                                    for ($i = 1; $i <= 5; $i++) {
                                        if ($i <= $fullStars) {
                                            echo '<i class="fas fa-star"></i>';
                                        } elseif ($i == $fullStars + 1 && $halfStar) {
                                            echo '<i class="fas fa-star-half-alt"></i>';
                                        } else {
                                            echo '<i class="far fa-star"></i>';
                                        }
                                    }
                                    ?>
                                </span>
                                (<?= $product['rating'] ?>)
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Diskon</span>
                            <span class="info-value text-success fw-bold">
                                <?= round($product['discountPercentage']) ?>%
                            </span>
                        </div>
                        <div class="info-item">
                            <span class="info-label">Minimum Order</span>
                            <span class="info-value"><?= $product['minimumOrderQuantity'] ?> unit</span>
                        </div>
                    </div>
                </div>
                
                <div class="d-grid gap-3 mt-4">
                    <a href="edit.php?id=<?= $product['id'] ?>" 
                       class="btn btn-warning btn-lg py-3">
                        <i class="fas fa-edit me-2"></i>Edit Produk
                    </a>
                    <button onclick="window.history.back()" 
                            class="btn btn-outline-secondary btn-lg py-3">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </button>
                </div>
            </div>
        </div>
    </div>
   <!-- Spesifikasi tambahan -->
    <div class="row">
        <div class="col-md-6 mb-4">
            <div class="detail-info">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-ruler-combined me-2 text-primary"></i>Dimensi Produk
                </h5>
                <div class="info-item">
                    <span class="info-label">Lebar</span>
                    <span class="info-value"><?= $product['dimensions']['width'] ?> cm</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Tinggi</span>
                    <span class="info-value"><?= $product['dimensions']['height'] ?> cm</span>
                </div>
                <div class="info-item">
                    <span class="info-label">Kedalaman</span>
                    <span class="info-value"><?= $product['dimensions']['depth'] ?> cm</span>
                </div>
            </div>
        </div>
        
        <div class="col-md-6 mb-4">
            <div class="detail-info">
                <h5 class="fw-bold mb-3">
                    <i class="fas fa-info-circle me-2 text-primary"></i>Informasi Lainnya
                </h5>
                <div class="info-item">
                    <span class="info-label">Status</span>
                    <span class="info-value badge bg-<?= $product['availabilityStatus'] == 'In Stock' ? 'success' : 'warning' ?>">
                        <?= $product['availabilityStatus'] ?>
                    </span>
                </div>
                <div class="info-item">
                    <span class="info-label">Garansi</span>
                    <span class="info-value"><?= htmlspecialchars($product['warrantyInformation']) ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Pengiriman</span>
                    <span class="info-value"><?= htmlspecialchars($product['shippingInformation']) ?></span>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="footer">
    <div class="container">
        <p class="mb-0">
            <i class="fas fa-cube me-1"></i> Detail Produk &copy; <?= date('Y') ?>
        </p>
    </div>
</footer>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

</div>

</body>
</html>
