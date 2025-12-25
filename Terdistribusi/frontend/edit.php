<?php
$id = $_GET['id'] ?? 0;
$errorMessage = '';
$product = null;

/* ======================
   AMBIL DETAIL PRODUK
   ====================== */
if (!is_numeric($id) || $id <= 0) {
    $errorMessage = "ID produk tidak valid.";
} else {
    $apiDetail = "http://localhost/terdistribusi/beckend/api.php?action=detail&id=$id";
    $response = @file_get_contents($apiDetail);

    if ($response === false) {
        $errorMessage = "❌ Gagal menghubungi API produk.";
    } else {
        $product = json_decode($response, true);
        if (isset($product['error'])) {
            $errorMessage = $product['message'];
            $product = null;
        }
    }
}

/* ======================
   PROSES UPDATE (SIMULASI)
   ====================== */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header("Location: index.php?status=updated");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Produk</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <a href="index.php" class="back-btn mb-4">
        <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
    </a>

    <?php if ($errorMessage): ?>
        <div class="alert alert-danger alert-custom mb-4">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-circle me-3 fs-4"></i>
                <div>
                    <h5 class="alert-heading mb-1">Gagal Memuat Data</h5>
                    <p class="mb-0"><?= htmlspecialchars($errorMessage) ?></p>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <?php if ($product): ?>
    <div class="edit-form-container">
        <div class="text-center mb-5">
            <h1 class="fw-bold">
                <i class="fas fa-edit me-2 text-warning"></i>Edit Produk
            </h1>
            <p class="text-muted">Perbarui informasi produk di bawah ini</p>
        </div>

        <form method="POST" id="editProductForm">
            <!-- Informasi Dasar -->
            <div class="form-section">
                <h6><i class="fas fa-info-circle me-2"></i>Informasi Dasar</h6>
                <div class="row">
                    <div class="col-md-8 mb-3">
                        <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control"
                               value="<?= htmlspecialchars($product['title']) ?>" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kategori</label>
                        <select name="category" class="form-select">
                            <option value="<?= htmlspecialchars($product['category']) ?>" selected>
                                <?= htmlspecialchars($product['category']) ?>
                            </option>
                            <option value="Electronics">Electronics</option>
                            <option value="Furniture">Furniture</option>
                            <option value="Clothing">Clothing</option>
                            <option value="Books">Books</option>
                            <option value="Beauty">Beauty</option>
                        </select>
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Brand</label>
                        <input type="text" name="brand" class="form-control"
                               value="<?= htmlspecialchars($product['brand']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">SKU</label>
                        <input type="text" name="sku" class="form-control"
                               value="<?= htmlspecialchars($product['sku']) ?>">
                    </div>
                </div>
            </div>

            <!-- Harga & Stok -->
            <div class="form-section">
                <h6><i class="fas fa-dollar-sign me-2"></i>Harga & Stok</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Harga ($) <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text">$</span>
                            <input type="number" step="0.01" name="price" class="form-control"
                                   value="<?= $product['price'] ?>" required>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Diskon (%)</label>
                        <div class="input-group">
                            <input type="number" step="0.01" name="discountPercentage" class="form-control"
                                   value="<?= $product['discountPercentage'] ?>">
                            <span class="input-group-text">%</span>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stock" class="form-control"
                               value="<?= $product['stock'] ?>">
                    </div>
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="form-section">
                <h6><i class="fas fa-align-left me-2"></i>Deskripsi Produk</h6>
                <div class="mb-3">
                    <label class="form-label">Deskripsi Lengkap</label>
                    <textarea name="description" class="form-control" rows="5" 
                              placeholder="Deskripsikan produk secara detail..."><?= htmlspecialchars($product['description']) ?></textarea>
                </div>
            </div>

            <!-- Dimensi -->
            <div class="form-section">
                <h6><i class="fas fa-ruler-combined me-2"></i>Dimensi Produk</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Lebar (cm)</label>
                        <input type="number" step="0.01" name="width" class="form-control"
                               value="<?= $product['dimensions']['width'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Tinggi (cm)</label>
                        <input type="number" step="0.01" name="height" class="form-control"
                               value="<?= $product['dimensions']['height'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Kedalaman (cm)</label>
                        <input type="number" step="0.01" name="depth" class="form-control"
                               value="<?= $product['dimensions']['depth'] ?>">
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="form-section">
                <h6><i class="fas fa-cogs me-2"></i>Informasi Tambahan</h6>
                <div class="row">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Status Ketersediaan</label>
                        <select name="availabilityStatus" class="form-select">
                            <option value="In Stock" <?= $product['availabilityStatus'] == 'In Stock' ? 'selected' : '' ?>>In Stock</option>
                            <option value="Low Stock" <?= $product['availabilityStatus'] == 'Low Stock' ? 'selected' : '' ?>>Low Stock</option>
                            <option value="Out of Stock" <?= $product['availabilityStatus'] == 'Out of Stock' ? 'selected' : '' ?>>Out of Stock</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Minimum Order</label>
                        <input type="number" name="minimumOrderQuantity" class="form-control"
                               value="<?= $product['minimumOrderQuantity'] ?>">
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Berat (kg)</label>
                        <input type="number" step="0.01" name="weight" class="form-control"
                               value="<?= $product['weight'] ?>">
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Informasi Garansi</label>
                        <input type="text" name="warrantyInformation" class="form-control"
                               value="<?= htmlspecialchars($product['warrantyInformation']) ?>">
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label">Informasi Pengiriman</label>
                        <input type="text" name="shippingInformation" class="form-control"
                               value="<?= htmlspecialchars($product['shippingInformation']) ?>">
                    </div>
                </div>
            </div>

            <!-- Gambar -->
            <div class="form-section">
                <h6><i class="fas fa-image me-2"></i>Gambar Produk</h6>
                <div class="row align-items-center">
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Thumbnail Saat Ini</label><br>
                        <img src="<?= $product['thumbnail'] ?>" 
                             class="img-thumbnail rounded shadow-sm"
                             style="width: 200px; height: 150px; object-fit: cover;"
                             onerror="this.src='https://via.placeholder.com/200x150?text=No+Image'">
                    </div>
                    <div class="col-md-8 mb-3">
                        <label class="form-label">URL Gambar Baru</label>
                        <input type="url" name="thumbnail" class="form-control"
                               placeholder="https://example.com/image.jpg"
                               value="<?= $product['thumbnail'] ?>">
                        <small class="text-muted">Masukkan URL gambar yang valid</small>
                    </div>
                </div>
            </div>

            <!-- Tombol Aksi -->
            <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                <a href="detail.php?id=<?= $product['id'] ?>" 
                   class="btn btn-outline-secondary btn-lg px-5">
                    <i class="fas fa-times me-2"></i>Batal
                </a>
                <button type="submit" class="btn btn-warning btn-lg px-5">
                    <i class="fas fa-save me-2"></i>Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <div class="alert alert-warning alert-custom mt-4">
        <div class="d-flex align-items-center">
            <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
            <div>
                <h5 class="alert-heading mb-1">Perhatian!</h5>
                <p class="mb-0">Perubahan hanya simulasi menggunakan API publik DummyJSON. Data tidak akan benar-benar diperbarui di server.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</div>

<footer class="footer">
    <div class="container">
        <p class="mb-0">
            <i class="fas fa-edit me-1"></i> Edit Produk &copy; <?= date('Y') ?>
        </p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
<script>
// Form validation
document.getElementById('editProductForm').addEventListener('submit', function(e) {
    const price = document.querySelector('input[name="price"]').value;
    const stock = document.querySelector('input[name="stock"]').value;
    
    if (parseFloat(price) <= 0) {
        e.preventDefault();
        alert('Harga harus lebih dari 0');
        return false;
    }
    
    if (parseInt(stock) < 0) {
        e.preventDefault();
        alert('Stok tidak boleh negatif');
        return false;
    }
    
    // Simulasi loading
    const submitBtn = this.querySelector('button[type="submit"]');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
});
</script>

</body>
</html>