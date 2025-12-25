<?php
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_POST['title']) || empty($_POST['price']) || empty($_POST['category'])) {
        $errorMessage = 'Nama produk, harga, dan kategori wajib diisi.';
    } else {
        // ⛔ DummyJSON tidak benar-benar menyimpan data
        // ✅ Anggap selalu sukses (simulasi)
        header("Location: index.php?status=created");
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk Baru</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="bg-light">

<!-- HEADER -->
<header class="header">
    <div class="container">
        <div class="d-flex justify-content-between align-items-center">
            <div>
                <h1><i class="fas fa-plus-circle me-2"></i>Tambah Produk Baru</h1>
                <p>Tambahkan produk baru ke dalam sistem</p>
            </div>
            <a href="index.php" class="back-btn">
                <i class="fas fa-arrow-left me-2"></i>Kembali
            </a>
        </div>
    </div>
</header>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">

            <?php if ($errorMessage): ?>
                <div class="alert alert-danger alert-custom mb-4">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-exclamation-triangle me-3 fs-4"></i>
                        <div>
                            <h5 class="alert-heading mb-1">Peringatan!</h5>
                            <p class="mb-0"><?= htmlspecialchars($errorMessage) ?></p>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <div class="card-custom p-4 mb-4">
                <div class="text-center mb-5">
                    <h2 class="fw-bold text-success">
                        <i class="fas fa-cube me-2"></i>Form Tambah Produk
                    </h2>
                    <p class="text-muted">Isi informasi produk di bawah ini dengan lengkap</p>
                </div>

                <form method="POST" id="tambahProdukForm">
                    
                    <!-- INFORMASI DASAR -->
                    <div class="form-section">
                        <h6><i class="fas fa-info-circle me-2"></i>Informasi Dasar Produk</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="title" class="form-control" 
                                   placeholder="Contoh: iPhone 14 Pro Max" required>
                            <small class="text-muted">Masukkan nama produk yang jelas dan deskriptif</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Deskripsi Produk</label>
                            <textarea name="description" class="form-control" rows="4" 
                                      placeholder="Deskripsikan detail produk, fitur, dan spesifikasi..."></textarea>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                <select name="category" class="form-select" required>
                                    <option value="" selected disabled>Pilih kategori</option>
                                    <option value="Electronics">Electronics</option>
                                    <option value="Smartphones">Smartphones</option>
                                    <option value="Laptops">Laptops</option>
                                    <option value="Furniture">Furniture</option>
                                    <option value="Fashion">Fashion</option>
                                    <option value="Beauty">Beauty</option>
                                    <option value="Books">Books</option>
                                    <option value="Sports">Sports</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Brand / Merek</label>
                                <input type="text" name="brand" class="form-control" 
                                       placeholder="Contoh: Apple, Samsung, Nike">
                            </div>
                        </div>
                    </div>

                    <!-- HARGA & STOK -->
                    <div class="form-section">
                        <h6><i class="fas fa-dollar-sign me-2"></i>Harga & Stok</h6>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Harga ($) <span class="text-danger">*</span></label>
                                <div class="input-group">
                                    <span class="input-group-text">$</span>
                                    <input type="number" step="0.01" name="price" class="form-control" 
                                           placeholder="0.00" required min="0">
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Diskon (%)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="discountPercentage" 
                                           class="form-control" placeholder="0" min="0" max="100">
                                    <span class="input-group-text">%</span>
                                </div>
                            </div>

                            <div class="col-md-4 mb-3">
                                <label class="form-label">Stok Tersedia</label>
                                <input type="number" name="stock" class="form-control" 
                                       placeholder="0" min="0" value="0">
                            </div>
                        </div>
                    </div>

                    <!-- INFORMASI TAMBAHAN -->
                    <div class="form-section">
                        <h6><i class="fas fa-star me-2"></i>Informasi Tambahan</h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Rating Awal (0 - 5)</label>
                                <div class="input-group">
                                    <input type="number" step="0.1" name="rating" class="form-control" 
                                           placeholder="0.0" min="0" max="5">
                                    <span class="input-group-text">/5</span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">SKU (Stock Keeping Unit)</label>
                                <input type="text" name="sku" class="form-control" 
                                       placeholder="SKU-001">
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Tags (pisahkan dengan koma)</label>
                            <input type="text" name="tags" class="form-control"
                                   placeholder="smartphone, apple, premium">
                            <small class="text-muted">Contoh: smartphone, apple, premium, 256gb</small>
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Berat (kg)</label>
                                <div class="input-group">
                                    <input type="number" step="0.01" name="weight" 
                                           class="form-control" placeholder="0.00" min="0">
                                    <span class="input-group-text">kg</span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label class="form-label">Minimum Order</label>
                                <input type="number" name="minimumOrderQuantity" class="form-control" 
                                       placeholder="1" min="1" value="1">
                            </div>
                        </div>
                    </div>

                    <!-- GAMBAR PRODUK -->
                    <div class="form-section">
                        <h6><i class="fas fa-image me-2"></i>Gambar Produk</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">URL Thumbnail</label>
                            <input type="url" name="thumbnail" class="form-control"
                                   placeholder="https://cdn.dummyjson.com/product-images/1/thumbnail.jpg">
                            <small class="text-muted">Masukkan URL gambar produk yang valid</small>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Preview Gambar</label>
                            <div class="border rounded p-3 text-center" style="min-height: 150px; background-color: #f8f9fa;">
                                <div id="imagePreview" class="d-none">
                                    <img id="previewImage" class="img-fluid rounded" 
                                         style="max-height: 200px; object-fit: contain;">
                                </div>
                                <div id="noImagePreview" class="py-4">
                                    <i class="fas fa-image fa-3x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Preview gambar akan muncul di sini</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- DIMENSI PRODUK -->
                    <div class="form-section">
                        <h6><i class="fas fa-ruler-combined me-2"></i>Dimensi Produk</h6>
                        
                        <div class="row">
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Panjang (cm)</label>
                                <input type="number" step="0.01" name="length" class="form-control" 
                                       placeholder="0.00" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Lebar (cm)</label>
                                <input type="number" step="0.01" name="width" class="form-control" 
                                       placeholder="0.00" min="0">
                            </div>
                            <div class="col-md-4 mb-3">
                                <label class="form-label">Tinggi (cm)</label>
                                <input type="number" step="0.01" name="height" class="form-control" 
                                       placeholder="0.00" min="0">
                            </div>
                        </div>
                    </div>

                    <!-- INFORMASI PENGIRIMAN & GARANSI -->
                    <div class="form-section">
                        <h6><i class="fas fa-shipping-fast me-2"></i>Pengiriman & Garansi</h6>
                        
                        <div class="mb-3">
                            <label class="form-label">Status Ketersediaan</label>
                            <select name="availabilityStatus" class="form-select">
                                <option value="In Stock" selected>Tersedia</option>
                                <option value="Low Stock">Stok Terbatas</option>
                                <option value="Out of Stock">Habis</option>
                                <option value="Pre Order">Pre Order</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Informasi Garansi</label>
                            <input type="text" name="warrantyInformation" class="form-control"
                                   placeholder="Contoh: Garansi 1 tahun">
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Informasi Pengiriman</label>
                            <input type="text" name="shippingInformation" class="form-control"
                                   placeholder="Contoh: Gratis ongkir seluruh Indonesia">
                        </div>
                    </div>

                    <!-- TOMBOL AKSI -->
                    <div class="d-flex justify-content-between align-items-center mt-5 pt-4 border-top">
                        <button type="reset" class="btn btn-outline-secondary btn-lg px-5">
                            <i class="fas fa-redo me-2"></i>Reset Form
                        </button>
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="fas fa-save me-2"></i>Simpan Produk
                        </button>
                    </div>
                </form>
            </div>

            <!-- CATATAN INFORMASI -->
            <div class="alert alert-warning alert-custom mt-4">
                <div class="d-flex align-items-center">
                    <i class="fas fa-info-circle me-3 fs-4"></i>
                    <div>
                        <h5 class="alert-heading mb-1">Informasi Penting</h5>
                        <p class="mb-0">Data hanya disimpan secara simulasi menggunakan API DummyJSON. 
                        Data tidak akan benar-benar tersimpan di server.</p>
                        <small class="d-block mt-2">
                            <i class="fas fa-asterisk me-1"></i> Field dengan tanda (<span class="text-danger">*</span>) wajib diisi
                        </small>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<!-- FOOTER -->
<footer class="footer">
    <div class="container">
        <p class="mb-0">
            <i class="fas fa-plus-circle me-1"></i> Tambah Produk &copy; <?= date('Y') ?>
        </p>
    </div>
</footer>

<!-- SCRIPTS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>

<script>
// Preview gambar saat URL diinput
document.querySelector('input[name="thumbnail"]').addEventListener('input', function(e) {
    const imageUrl = e.target.value;
    const previewDiv = document.getElementById('imagePreview');
    const noPreviewDiv = document.getElementById('noImagePreview');
    const previewImage = document.getElementById('previewImage');
    
    if (imageUrl && isValidUrl(imageUrl)) {
        previewImage.src = imageUrl;
        previewDiv.classList.remove('d-none');
        noPreviewDiv.classList.add('d-none');
        
        // Handle error gambar
        previewImage.onerror = function() {
            previewDiv.classList.add('d-none');
            noPreviewDiv.classList.remove('d-none');
        };
    } else {
        previewDiv.classList.add('d-none');
        noPreviewDiv.classList.remove('d-none');
    }
});

// Validasi URL
function isValidUrl(string) {
    try {
        new URL(string);
        return true;
    } catch (_) {
        return false;
    }
}

// Validasi form sebelum submit
document.getElementById('tambahProdukForm').addEventListener('submit', function(e) {
    const price = document.querySelector('input[name="price"]').value;
    const stock = document.querySelector('input[name="stock"]').value;
    const discount = document.querySelector('input[name="discountPercentage"]').value;
    
    // Validasi harga
    if (parseFloat(price) <= 0) {
        e.preventDefault();
        alert('Harga harus lebih dari 0');
        return false;
    }
    
    // Validasi stok
    if (parseInt(stock) < 0) {
        e.preventDefault();
        alert('Stok tidak boleh negatif');
        return false;
    }
    
    // Validasi diskon
    if (parseFloat(discount) < 0 || parseFloat(discount) > 100) {
        e.preventDefault();
        alert('Diskon harus antara 0% - 100%');
        return false;
    }
    
    // Simulasi loading
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
    submitBtn.disabled = true;
    
    // Reset button setelah 3 detik jika form tidak submit
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 3000);
});

// Reset form handler
document.querySelector('button[type="reset"]').addEventListener('click', function() {
    if (confirm('Anda yakin ingin mengosongkan semua field?')) {
        document.getElementById('imagePreview').classList.add('d-none');
        document.getElementById('noImagePreview').classList.remove('d-none');
    }
});
</script>

</body>
</html>