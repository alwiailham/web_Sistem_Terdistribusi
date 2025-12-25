<?php

// Mengatur response menjadi JSON
header("Content-Type: application/json");

// Mengambil parameter action dari URL
$action = $_GET['action'] ?? '';

// Menentukan proses berdasarkan action
switch ($action) {

    // =========================
    // GET ALL PRODUCTS / SEARCH
    // =========================
    case 'products':

        // Ambil keyword pencarian (jika ada)
        $search = $_GET['search'] ?? '';

        // Ambil halaman pagination
        $page  = $_GET['page'] ?? 1;
        $limit = 10;

        // Validasi halaman
        $page = max(1, intval($page));
        $skip = ($page - 1) * $limit;

        // Tentukan endpoint API DummyJSON
        $url = ($search !== '')
            ? "https://dummyjson.com/products/search?q=" . urlencode($search) . "&limit=$limit&skip=$skip"
            : "https://dummyjson.com/products?limit=$limit&skip=$skip";

        // Ambil data dari API
        $result = @file_get_contents($url);

        // Jika gagal mengakses API
        if ($result === false) {
            echo json_encode([
                'error' => true,
                'message' => 'Gagal mengakses API produk'
            ]);
            exit;
        }

        // Tampilkan data produk
        echo $result;
        break;

    // =========================
    // GET DETAIL PRODUCT
    // =========================
    case 'detail':

        // Ambil ID produk
        $id = $_GET['id'] ?? '';

        // Validasi ID
        if (!is_numeric($id)) {
            echo json_encode([
                'error' => true,
                'message' => 'ID produk tidak valid'
            ]);
            exit;
        }

        // Ambil detail produk
        $result = @file_get_contents("https://dummyjson.com/products/$id");

        // Jika produk tidak ditemukan
        if ($result === false) {
            echo json_encode([
                'error' => true,
                'message' => 'Produk tidak ditemukan'
            ]);
            exit;
        }

        // Tampilkan detail produk
        echo $result;
        break;

    // =========================
    // UPDATE PRODUCT (SIMULASI)
    // =========================
    case 'update':

        // Ambil ID produk
        $id = $_POST['id'] ?? '';

        // Validasi ID
        if (!is_numeric($id)) {
            echo json_encode([
                'error' => true,
                'message' => 'ID wajib diisi'
            ]);
            exit;
        }

        // Data produk yang akan diperbarui
        $data = [
            'title'       => $_POST['title'] ?? '',
            'price'       => $_POST['price'] ?? 0,
            'description' => $_POST['description'] ?? ''
        ];

        // Request PUT ke API DummyJSON
        $ch = curl_init("https://dummyjson.com/products/$id");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => "PUT",
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => ["Content-Type: application/json"]
        ]);

        // Kirim request dan tampilkan hasil
        echo curl_exec($ch);
        curl_close($ch);
        break;

    // =========================
    // CREATE PRODUCT (POST)
    // =========================
    case 'create':

        // Validasi input wajib
        if (empty($_POST['title']) || empty($_POST['price'])) {
            echo json_encode([
                'error' => true,
                'message' => 'Title dan Price wajib diisi'
            ]);
            exit;
        }

        // Data produk baru
        $data = [
            'title'       => $_POST['title'],
            'price'       => (float) $_POST['price'],
            'description' => $_POST['description'] ?? '',
            'category'    => $_POST['category'] ?? 'others',
            'stock'       => $_POST['stock'] ?? 0,
            'brand'       => $_POST['brand'] ?? ''
        ];

        // Request POST ke API DummyJSON
        $ch = curl_init("https://dummyjson.com/products/add");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($data),
            CURLOPT_HTTPHEADER     => ["Content-Type: application/json"]
        ]);

        // Eksekusi request
        $response = curl_exec($ch);

        // Cek error
        if ($response === false) {
            echo json_encode([
                'error' => true,
                'message' => 'Gagal menambahkan produk'
            ]);
        } else {
            echo $response;
        }

        curl_close($ch);
        break;

    // =========================
    // DELETE PRODUCT (SIMULASI)
    // =========================
    case 'delete':

        // Ambil ID produk
        $id = $_POST['id'] ?? '';

        // Validasi ID
        if (!is_numeric($id)) {
            echo json_encode([
                'error' => true,
                'message' => 'ID produk tidak valid'
            ]);
            exit;
        }

        // Request DELETE ke API DummyJSON
        $ch = curl_init("https://dummyjson.com/products/$id");
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST  => "DELETE"
        ]);

        // Eksekusi dan tampilkan hasil
        echo curl_exec($ch);
        curl_close($ch);
        break;

    // =========================
    // ACTION TIDAK VALID
    // =========================
    default:
        echo json_encode([
            'error' => true,
            'message' => 'Action tidak valid'
        ]);
}
