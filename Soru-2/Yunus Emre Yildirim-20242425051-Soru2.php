<?php
$marketAdi = "Yunus Market";
$tarih = "31 Mart 2026";
$durum = "Marketimiz şu an Açıktır.";
$kampanya = "Tüm içeceklerde %20 indirim var!";
?>

<html>
<head>
    <title>Ödev 2 - PHP</title>
</head>
<body>
    <h1>Hoşgeldiniz: <?php echo $marketAdi; ?></h1>

    <p>Bugünün Tarihi: <?php echo $tarih; ?></p>

    <div style="color: green;">
        <b>Bilgi:</b> <?php echo $durum; ?>
    </div>

    <div style="background: yellow;">
        <strong>Duyuru:</strong> <?php echo $kampanya; ?>
    </div>
</body>
</html>