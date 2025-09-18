<?php
// urun_detay.php
require_once 'db.php';
$urun_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare('SELECT u.*, m.isim AS marka FROM urunler u LEFT JOIN markalar m ON u.marka_id = m.id WHERE u.id = ?');
$stmt->execute([$urun_id]);
$urun = $stmt->fetch();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($urun['isim']); ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        .modal {
            max-width: 500px;
            margin: 40px auto;
            background: #22223a;
            border-radius: 12px;
            box-shadow: 0 2px 16px rgba(0,0,0,0.18);
            padding: 32px 24px;
            color: #fff;
        }
        .modal img {
            width: 100%;
            max-width: 320px;
            border-radius: 10px;
            margin: 18px auto 0 auto;
            display: block;
            background: #fff;
            padding: 8px;
        }
        .modal-title {
            font-size: 1.3em;
            font-weight: bold;
            margin-bottom: 18px;
            text-align: center;
        }
        .modal-table {
            width: 100%;
            margin-bottom: 18px;
        }
        .modal-table td {
            padding: 6px 8px;
        }
        .modal-table td:first-child {
            color: #aaa;
            width: 120px;
        }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="modal">
        <div class="modal-title"><?php echo htmlspecialchars($urun['isim']); ?></div>
        <table class="modal-table">
            <tr><td>Ürün</td><td><?php echo htmlspecialchars($urun['isim']); ?></td></tr>
            <tr><td>Marka</td><td><?php echo htmlspecialchars($urun['marka']); ?></td></tr>
            <tr><td>Paket</td><td><?php echo htmlspecialchars($urun['paket']); ?></td></tr>
            <tr><td>Barkod</td><td><?php echo htmlspecialchars($urun['barkod']); ?></td></tr>
            <tr><td>Paket Barkod</td><td><?php echo htmlspecialchars($urun['paket_barkod']); ?></td></tr>
        </table>
        <img src="assets/images/<?php echo htmlspecialchars($urun['resim']); ?>" alt="<?php echo htmlspecialchars($urun['isim']); ?>">
    </div>
</body>
</html>
