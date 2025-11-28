<?php
// ========================================
// MEMULAI SESSION (HANYA JIKA BELUM DIMULAI)
// ========================================
if (!session_id()) {
    session_start();
}

// ========================================
// FUNGSI: MENGAMBIL DAFTAR PRODUK
// ========================================
function getProducts() {
    return [
        // Produk 1
        [
            'id' => 1,
            'name' => 'Binder B5',
            'price' => 60000,
            'image' => 'image/binder_b5.jpeg',
            'description' => 'Binder ringkas untuk catatan B5, cocok untuk sekolah atau kantor.'
        ],

        // Produk 2
        [
            'id' => 2,
            'name' => 'Loose Leaf B5',
            'price' => 15000,
            'image' => 'image/loose_leaf_b5.jpeg',
            'description' => 'Kertas loose leaf B5, mudah dilepas dan dipasang.'
        ],

        // Produk 3
        [
            'id' => 3,
            'name' => 'Pencilcase',
            'price' => 30000,
            'image' => 'image/pencilcase.jpeg',
            'description' => 'Tempat pensil multifungsi, tahan lama dan stylish.'
        ],

        // Produk 4 – FIX ERROR (sebelumnya ada "20000x")
        [
            'id' => 4,
            'name' => 'Stabilo Satu Paket Warna Pink',
            'price' => 20000, // ← sudah diperbaiki
            'image' => 'image/stabilo.jpeg',
            'description' => 'Paket stabilo warna pink, sempurna untuk highlight dan kreativitas.'
        ],
    ];
}

// FUNGSI: MENAMBAHKAN PRODUK KE KERANJANG
function addToCart($productId, $quantity = 0) {

    // Jika keranjang belum ada, buat array kosong
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Jika produk sudah ada di keranjang → tambahkan jumlahnya
    if (isset($_SESSION['cart'][$productId])) {
        $_SESSION['cart'][$productId] += $quantity;
    } 
    // Jika belum ada → set jumlah awal
    else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}


// FUNGSI: MENGAMBIL ISI KERANJANG LENGKAP DENGAN DETAIL
function getCart() {
    $products = getProducts();   // Ambil daftar semua produk
    $cart = [];

    // Jika keranjang ada di session
    if (isset($_SESSION['cart'])) {

        // Loop setiap item keranjang
        foreach ($_SESSION['cart'] as $id => $qty) {

            // Cari produk berdasarkan ID
            foreach ($products as $product) {
                if ($product['id'] == $id) {

                    // Gabungkan dengan jumlahnya
                    $cart[] = [
                        'product' => $product,
                        'quantity' => $qty
                    ];

                    break;
                }
            }
        }
    }

    return $cart;
}

// =============================================
// FUNGSI: MENGHAPUS PRODUK DARI KERANJANG
// =============================================
function removeFromCart($productId) {
    if (isset($_SESSION['cart'][$productId])) {
        unset($_SESSION['cart'][$productId]);
    }
}

// =============================================
// FUNGSI: UPDATE JUMLAH PRODUK DI KERANJANG
// =============================================
function updateCart($productId, $quantity) {

    // Jika jumlah jadi 0 → hapus produk
    if ($quantity <= 0) {
        removeFromCart($productId);
    } 
    // Jika tidak → update jumlahnya
    else {
        $_SESSION['cart'][$productId] = $quantity;
    }
}

// =============================================
// FUNGSI: MENGHITUNG TOTAL BELANJA
// =============================================
function getTotal() {
    $cart = getCart();
    $total = 0;

    // Hitung total harga = harga × kuantitas
    foreach ($cart as $item) {
        $total += $item['product']['price'] * $item['quantity'];
    }

    return $total;
}
?>
