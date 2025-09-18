<?php
$activePage = 'urunler';
require_once 'db.php';
// Tüm ürünleri ve markaları çek
$stmt = $pdo->query('SELECT u.*, m.isim AS marka FROM urunler u LEFT JOIN markalar m ON u.marka_id = m.id ORDER BY m.isim, u.isim');
$urunler = $stmt->fetchAll();
// Markalara göre gruplandır
$gruplar = [];
foreach ($urunler as $urun) {
    $gruplar[$urun['marka']][] = $urun;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>Ürünler - Grid</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #181818; color: #fff; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; }
        .container { max-width: 1200px; margin: 0 auto; padding: 0 0 32px 0; }
        .products-header { display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px; }
        .products-title { font-size: 2em; font-weight: bold; color: #fff; margin: 0; }
    .search-box { display: flex; align-items: center; background: #22223a; border-radius: 8px; padding: 2px 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.10); min-width: 120px; height: 30px; }
    .search-box input { background: transparent; border: none; color: #fff; font-size: 0.95em; padding: 2px 0; outline: none; width: 80px; }
    .search-icon { margin-left: 6px; color: #aaa; font-size: 1em; }
        .product-group-title { color: #fff; font-size: 1.2em; margin: 32px 0 16px 0; font-weight: bold; }
    .product-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(140px, 1fr)); gap: 16px; margin-bottom: 12px; }
    .product-box { background: #22223a; border-radius: 10px; box-shadow: 0 2px 8px rgba(0,0,0,0.10); display: flex; flex-direction: column; align-items: center; padding: 10px 6px 8px 6px; min-height: 140px; transition: box-shadow 0.2s; cursor: pointer; }
    .product-box:hover { box-shadow: 0 4px 16px rgba(0,0,0,0.18); }
    .product-box img { width: 70px; height: 70px; object-fit: contain; background: #fff; border-radius: 8px; margin-bottom: 8px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
    .product-name { font-weight: bold; font-size: 0.95em; color: #fff; text-align: center; margin-top: 4px; line-height: 1.2; }
        #modal-overlay { display: none; }
        #modal-detail {
            position: fixed;
            top: 0;
            right: 0;
            height: 100vh;
            max-width: 420px;
            width: 100%;
            background: #22223a;
            border-radius: 0 0 0 16px;
            box-shadow: -4px 0 32px rgba(0,0,0,0.25);
            z-index: 1010;
            padding: 32px 24px 24px 24px;
            display: none;
            color: #fff;
            overflow-y: auto;
        }
        @media (max-width: 600px) {
            #modal-detail { max-width: 100vw; border-radius: 0; }
        }
        .modal-close { position: absolute; top: 18px; right: 18px; font-size: 1.5em; color: #aaa; background: none; border: none; cursor: pointer; z-index: 1020; transition: color 0.2s; }
        .modal-close:hover { color: #fff; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <div class="products-header">
            <h2 class="products-title">Ürünler</h2>
            <div class="search-box">
                <input type="text" placeholder="Ara" id="productSearch">
                <span class="search-icon">&#128269;</span>
            </div>
        </div>
        <?php foreach ($gruplar as $marka => $urunler): ?>
            <div class="product-group">
                <div class="product-group-title"> <?php echo htmlspecialchars($marka); ?> </div>
                <div class="product-grid">
                    <?php foreach ($urunler as $urun): ?>
                        <div class="product-box" onclick="showDetail(
                            '<?php echo htmlspecialchars(addslashes($urun['isim'])); ?>',
                            '<?php echo htmlspecialchars(addslashes($marka)); ?>|<?php echo htmlspecialchars(addslashes($urun['paket'])); ?>|<?php echo htmlspecialchars(addslashes($urun['barkod'])); ?>',
                            'assets/images/<?php echo htmlspecialchars(addslashes($urun['resim'])); ?>'
                        )">
                            <img src="assets/images/<?php echo htmlspecialchars($urun['resim']); ?>" alt="<?php echo htmlspecialchars($urun['isim']); ?>">
                            <div class="product-name"> <?php echo htmlspecialchars($urun['isim']); ?> </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endforeach; ?>
        <div id="modal-overlay"></div>
    <div id="modal-detail"></div>
    </div>
    <script>
    document.getElementById('productSearch').addEventListener('input', function() {
        var search = this.value.toLowerCase();
        document.querySelectorAll('.product-group').forEach(function(group) {
            var anyVisible = false;
            group.querySelectorAll('.product-box').forEach(function(box) {
                var name = box.querySelector('.product-name').textContent.toLowerCase();
                if (search === '' || name.includes(search)) {
                    box.style.display = '';
                    anyVisible = true;
                } else {
                    box.style.display = 'none';
                }
            });
            // Marka başlığını ve gridini göster/gizle
            group.style.display = anyVisible ? '' : 'none';
        });
    });
    function showDetail(name, desc, img) {
        var modal = document.getElementById('modal-detail');
        // desc parametresi: "Ürün|Marka|Paket|Barkod" şeklinde gelmeli
        var aciklama = desc.split('|');
        var urun = name;
        var marka = aciklama[0] ? aciklama[0] : '';
        var paket = aciklama[1] ? aciklama[1] : '';
        var barkod = aciklama[2] ? aciklama[2] : '';
        modal.style.display = 'block';
        modal.innerHTML =
            '<button class="modal-close" onclick="closeModal()" style="position:absolute;top:18px;right:18px;font-size:1.5em;color:#aaa;background:none;border:none;cursor:pointer;z-index:1020;">&#10005;</button>' +
            '<div style="font-size:1.3em;font-weight:bold;margin-bottom:18px;text-align:center;">'+urun+'</div>'+
            '<table style="width:100%;margin-bottom:18px;border-collapse:collapse;">'+
                '<tr><td style="color:#aaa;padding:8px 0;width:80px;">Ürün</td><td style="font-weight:bold;color:#fff;">'+urun+'</td></tr>'+
                '<tr><td style="color:#aaa;padding:8px 0;">Marka</td><td style="font-weight:bold;color:#fff;">'+marka+'</td></tr>'+
                '<tr><td style="color:#aaa;padding:8px 0;">Paket</td><td style="font-weight:bold;color:#fff;">'+paket+'</td></tr>'+
                '<tr><td style="color:#aaa;padding:8px 0;">Barkod</td><td style="font-weight:bold;color:#fff;">'+barkod+'</td></tr>'+
            '</table>'+
            '<div style="width:100%;background:#fff;border-radius:16px;padding:16px 0;margin-bottom:0;display:flex;justify-content:center;align-items:center;">'+
                '<img src="'+img+'" alt="'+urun+'" style="width:90%;max-width:350px;border-radius:12px;box-shadow:0 2px 8px rgba(0,0,0,0.10);">'+
            '</div>';
    }
    function closeModal() {
        document.getElementById('modal-detail').style.display = 'none';
    }
    </script>
</body>
</html>
