<?php
// urunler.php
require_once 'db.php';
$marka_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
// Markanın adını çek
$stmtMarka = $pdo->prepare('SELECT isim FROM markalar WHERE id = ?');
$stmtMarka->execute([$marka_id]);
$marka = $stmtMarka->fetch();
$stmt = $pdo->prepare('SELECT * FROM urunler WHERE marka_id = ?');
$stmt->execute([$marka_id]);
$urunler = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $marka ? htmlspecialchars($marka['isim']) : 'Ürünler'; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <h2 class="brand-page-title" style="margin:32px 0 24px 0; font-size:2em; font-weight:bold; color:#fff;"> <?php echo $marka ? htmlspecialchars($marka['isim']) : 'Ürünler'; ?> </h2>
        <div class="products-list">
            <?php foreach ($urunler as $urun): ?>
                <a href="#" class="product-card" onclick="showDetail(<?php echo $urun['id']; ?>); return false;">
                    <img src="assets/images/<?php echo htmlspecialchars($urun['resim']); ?>" alt="<?php echo htmlspecialchars($urun['isim']); ?>">
                    <span><?php echo htmlspecialchars($urun['isim']); ?></span>
                    <span class="arrow-icon">&#8250;</span>
                </a>
            <?php endforeach; ?>
        </div>
        <div id="modal-overlay" style="display:none;"></div>
        <div id="modal-detail" style="display:none;"></div>
    </div>
    <script>
    function showDetail(id) {
        var overlay = document.getElementById('modal-overlay');
        var modal = document.getElementById('modal-detail');
        overlay.style.display = 'block';
        modal.style.display = 'block';
        modal.innerHTML = '<div style="text-align:center;padding:40px;">Yükleniyor...</div>';
        var xhr = new XMLHttpRequest();
        xhr.open('GET', 'urun_detay_ajax.php?id=' + id);
        xhr.onload = function() {
            if (xhr.status === 200) {
                modal.innerHTML = xhr.responseText;
            } else {
                modal.innerHTML = '<div style="color:red;">Detay yüklenemedi.</div>';
            }
        };
        xhr.send();
    }
    function closeModal() {
        document.getElementById('modal-overlay').style.display = 'none';
        document.getElementById('modal-detail').style.display = 'none';
    }
    document.getElementById('modal-overlay').onclick = closeModal;
    </script>
</body>
</html>
