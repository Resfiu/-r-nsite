<?php
// navbar.php
?>
<nav class="navbar">
    <div class="navbar-logo">
        <img src="assets/images/logo.png" alt="Logo" height="40">
    </div>
    <div class="navbar-title">ŞEREF DAĞITIM</div>
    <ul class="navbar-menu">
        <li><a href="index.php" class="<?php echo (isset($activePage) && $activePage=='markalar') ? 'active' : ''; ?>"><span class="menu-icon">&#128230;</span> Markalar</a></li>
        <li><a href="urunler_grid.php" class="<?php echo (isset($activePage) && $activePage=='urunler') ? 'active' : ''; ?>"><span class="menu-icon">&#128722;</span> Ürünler</a></li>
    <li><a href="iletisim.php" class="<?php echo (isset($activePage) && $activePage=='iletisim') ? 'active' : ''; ?>"><span class="menu-icon">&#128233;</span> İletişim</a></li>
    </ul>
</nav>
