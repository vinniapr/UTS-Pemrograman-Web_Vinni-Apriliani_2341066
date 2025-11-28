<?php
include 'functions.php';
$cart = getCart();
$total = getTotal();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['remove'])) {
        removeFromCart($_POST['product_id']);
        header('Location: cart.php');
    } elseif (isset($_POST['update'])) {
        updateCart($_POST['product_id'], $_POST['quantity']);
        header('Location: cart.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Belanja</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <header>
        <h1>Keranjang Belanja</h1>
    </header>
    <main>
        <?php if (empty($cart)): ?>
            <p>Keranjang kosong.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Harga</th>
                        <th>Jumlah</th>
                        <th>Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cart as $item): ?>
                        <tr>
                            <td><?php echo $item['product']['name']; ?></td>
                            <td>Rp <?php echo number_format($item['product']['price'], 0, ',', '.'); ?></td>
                            <td>
                                <div class="quantity-controls">
                                    <button class="qty-btn" onclick="changeQuantityInCart(<?php echo $item['product']['id']; ?>, -1)">-</button>
                                    <input type="number" id="cart-qty-<?php echo $item['product']['id']; ?>" value="<?php echo $item['quantity']; ?>" min="1" readonly>
                                    <button class="qty-btn" onclick="changeQuantityInCart(<?php echo $item['product']['id']; ?>, 1)">+</button>
                                </div>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <input type="hidden" id="hidden-qty-<?php echo $item['product']['id']; ?>" name="quantity" value="<?php echo $item['quantity']; ?>">
                                    <button type="submit" name="update" class="update-btn">Update</button>
                                </form>
                            </td>
                            <td>Rp <?php echo number_format($item['product']['price'] * $item['quantity'], 0, ',', '.'); ?></td>
                            <td>
                                <form method="post" style="display:inline;">
                                    <input type="hidden" name="product_id" value="<?php echo $item['product']['id']; ?>">
                                    <button type="submit" name="remove" class="remove-btn">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <p>Total: Rp <?php echo number_format($total, 0, ',', '.'); ?></p>
            <button class="checkout-btn" onclick="window.location.href='checkout.php'">Checkout</button>
        <?php endif; ?>
        <div class="bottom-links">
            <a href="index.php" class="back-btn">Kembali ke Produk</a>
        </div>
    </main>
    <script src="script.js"></script>
</body>
</html>