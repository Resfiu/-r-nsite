<?php
// urun_detay_ajax.php
require_once 'db.php';
$urun_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$stmt = $pdo->prepare('SELECT u.*, m.isim AS marka FROM urunler u LEFT JOIN markalar m ON u.marka_id = m.id WHERE u.id = ?');
$stmt->execute([$urun_id]);
$urun = $stmt->fetch();
if (!$urun) {
    echo '<div style="color:red;">Ürün bulunamadı.</div>';
    exit;
}
?>
<div class="detail-panel">
    <button class="detail-panel-close" onclick="window.parent.closeModal()">&#10005;</button>
    <div style="font-size:1.2em;font-weight:bold;margin-bottom:18px;text-align:center;">
        <?php echo htmlspecialchars($urun['isim']); ?>
    </div>
    <table style="width:100%;margin-bottom:18px;">
        <tr><td style="color:#aaa;width:120px;">Ürün</td><td><?php echo htmlspecialchars($urun['isim']); ?></td></tr>
        <tr><td style="color:#aaa;">Marka</td><td><?php echo htmlspecialchars($urun['marka']); ?></td></tr>
        <tr><td style="color:#aaa;">Açıklama</td><td><?php echo htmlspecialchars($urun['aciklama']); ?></td></tr>
        <tr><td style="color:#aaa;">Paket</td><td><?php echo htmlspecialchars($urun['paket']); ?></td></tr>
        <tr><td style="color:#aaa;">Barkod</td><td><?php echo htmlspecialchars($urun['barkod']); ?></td></tr>
        <tr><td style="color:#aaa;">Paket Barkod</td><td><?php echo htmlspecialchars($urun['paket_barkod']); ?></td></tr>
    </table>
    <img src="assets/images/<?php echo htmlspecialchars($urun['resim']); ?>" alt="<?php echo htmlspecialchars($urun['isim']); ?>">
</div>
<script>if(window.closeModal===undefined){window.closeModal=function(){document.getElementById('modal-overlay').style.display='none';document.getElementById('modal-detail').style.display='none';};}</script>
