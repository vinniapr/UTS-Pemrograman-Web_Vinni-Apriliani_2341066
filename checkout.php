<?php
include 'functions.php';
$cart = getCart();
$total = getTotal();
$showSuccess = false;

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    unset($_SESSION['cart']);
    $showSuccess = true;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Checkout</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Checkout</h1>
    </header>
    <main>
        <?php if ($showSuccess): ?>
            <div class="success-message">
                <img src="image/sukses.png" alt="Success" style="width:100px; height:100px;">
                <h2>Pembayaran Berhasil!</h2>
                <p>Terima kasih atas pembelian Anda. Klik di bawah untuk kembali.</p>
                <a href="index.php" class="back-btn">Kembali ke Produk</a>
            </div>
        <?php else: ?>
            <h2>Ringkasan Pesanan</h2>
            <ul>
                <?php foreach ($cart as $item): ?>
                    <li><?php echo $item['product']['name']; ?> x <?php echo $item['quantity']; ?> - Rp <?php echo number_format($item['product']['price'] * $item['quantity'], 0, ',', '.'); ?></li>
                <?php endforeach; ?>
            </ul>
            <p>Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></p>
            <form method="post">
                <label for="name">Nama:</label>
                <input type="text" id="name" name="name" required><br>
                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required><br>
                <label for="address">Alamat:</label>
                <textarea id="address" name="address" required></textarea><br>
                <button type="submit">Bayar</button>
            </form>
            <div class="bottom-links">
                <a href="cart.php" class="back-btn">Kembali ke Keranjang</a>
            </div>
        <?php endif; ?>
    </main>
</body>
</html> 