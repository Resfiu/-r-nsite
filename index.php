<?php
$activePage = 'markalar';
// index.php
require_once 'db.php';
$stmt = $pdo->query('SELECT * FROM markalar');
$brands = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Şeref Dağıtım</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="background:#181818; color:#fff; min-height:100vh;">
    <?php include 'navbar.php'; ?>
    <div class="container" style="max-width:1100px; margin:0 auto; padding:32px 16px;">
        <div class="main-logo">
            <img src="assets/images/logo.png" alt="Şeref Dağıtım" width="110" height="110">
            <h2>ŞEREF DAĞITIM</h2>
        </div>
        <div class="brands-header">
            <div class="brands-title">Markalar</div>
            <div class="search-box">
                <input type="text" placeholder="Ara" id="brandSearch">
                <span class="search-icon">&#128269;</span>
            </div>
        </div>
        <div class="brands-list" id="brandsList">
            <?php foreach ($brands as $brand): ?>
                <a href="urunler.php?id=<?php echo $brand['id']; ?>" class="brand-card">
                    <img src="assets/images/<?php echo htmlspecialchars($brand['logo']); ?>" alt="<?php echo htmlspecialchars($brand['isim']); ?>">
                    <span><?php echo htmlspecialchars($brand['isim']); ?></span>
                    <span class="arrow-icon">&#8250;</span>
                </a>
            <?php endforeach; ?>
        </div>
    </div>
    <script>
    document.getElementById('brandSearch').addEventListener('input', function() {
        var search = this.value.toLowerCase();
        var items = document.querySelectorAll('.brand-card');
        items.forEach(function(item) {
            var name = item.querySelector('span').textContent.toLowerCase();
            item.style.display = name.includes(search) ? '' : 'none';
        });
    });
    </script>
</body>
</html>
