<?php
$activePage = 'iletisim';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>İletişim - Şeref Dağıtım</title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { background: #181818; color: #fff; font-family: 'Segoe UI', Arial, sans-serif; margin: 0; }
        .container { max-width: 900px; margin: 0 auto; padding: 32px 0; }
        .main-logo { display: flex; flex-direction: column; align-items: center; margin-bottom: 24px; }
        .main-logo img { width: 140px; height: 140px; border-radius: 50%; background: #fff; margin-bottom: 18px; box-shadow: 0 2px 8px rgba(0,0,0,0.10); }
        .main-logo h2 { font-size: 2.2em; font-weight: bold; margin: 0; letter-spacing: 1px; }
        .main-logo p { color: #aaa; font-size: 1.1em; margin-top: 8px; }
        .desc { text-align: center; color: #ccc; font-size: 1.1em; margin-bottom: 32px; }
        .team-list { display: flex; flex-direction: column; gap: 24px; margin-top: 32px; }
        .team-card { display: flex; align-items: center; background: #22223a; border-radius: 16px; padding: 18px 24px; box-shadow: 0 2px 8px rgba(0,0,0,0.10); }
        .team-card img { width: 56px; height: 56px; border-radius: 50%; object-fit: cover; margin-right: 18px; background: #fff; }
        .team-info { flex: 1; }
        .team-name { font-weight: bold; font-size: 1.1em; color: #fff; }
        .team-title { color: #aaa; font-size: 1em; margin-top: 2px; }
        .team-region { color: #ccc; font-size: 0.98em; margin-top: 2px; }
        .team-call { margin-left: 18px; }
        .call-btn { background: #29294a; color: #fff; border: none; border-radius: 8px; padding: 8px 18px; font-size: 1em; cursor: pointer; display: flex; align-items: center; gap: 8px; transition: background 0.2s; }
        .call-btn:hover { background: #3a3a5a; }
        .call-icon { font-size: 1.2em; }
    </style>
</head>
<body>
    <?php include 'navbar.php'; ?>
    <div class="container">
        <div class="main-logo">
            <img src="assets/images/logo.png" alt="Şeref Dağıtım">
            <h2>ŞEREF DAĞITIM</h2>
            <p>Hızlı ve güvenilir hizmet anlayışıyla yanınızdayız...</p>
        </div>
        <div class="desc">
            Uygulamamız üzerinden bölgenizdeki tüm satış temsilcilerimize ve ekip yöneticisine ulaşabilirsiniz.<br>
            Bayiliğini yaptığımız markalar ve ürünlerimize uygulamamız içerisinden erişebilirsiniz.
        </div>
        <div class="team-list">
            <div class="team-card">
                <img src="assets/images/logo.png" alt="Şeref Gül">
                <div class="team-info">
                    <div class="team-name">Şeref Gül</div>
                    <div class="team-title">Şeref Sağızım</div>
                </div>
                <div class="team-call">
                    <button class="call-btn"><span class="call-icon">&#128222;</span> Ara</button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
