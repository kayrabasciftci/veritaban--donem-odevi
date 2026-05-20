<?php 
include 'baglanti.php'; 

$sorgu = $db->query("SELECT * FROM cv_bilgileri ORDER BY id DESC LIMIT 1");
$cv = $sorgu->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title><?php echo $cv['ad_soyad']; ?> - CV</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 40px; }
        .cv-kart { background: white; padding: 30px; max-width: 600px; margin: auto; border: 1px solid #ccc; position: relative; }
        .profil-fotografi { width: 80px; height: 80px; border: 2px solid #333; float: right; text-align: center; line-height: 80px; font-size: 40px; }
        .iletisim { margin-bottom: 20px; color: #555; }
        h1 { border-bottom: 2px solid #333; padding-bottom: 5px; color: #222; font-size: 20px; margin-top: 25px; }
        .btn { display: inline-block; padding: 10px 15px; background: #28a745; color: white; text-decoration: none; border-radius: 5px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div style="text-align: center;">
    <a href="guncelle.php?id=<?php echo $cv['id']; ?>" class="btn">CV Bilgilerini Değiştir / Güncelle</a>
</div>

<div class="cv-kart">
    <div class="profil-fotografi">☺</div>
    
    <h2><?php echo htmlspecialchars($cv['ad_soyad']); ?></h2>
    <div class="iletisim">
        <p><strong>Telefon:</strong> <?php echo htmlspecialchars($cv['telefon']); ?></p>
        <p><strong>E-posta:</strong> <?php echo htmlspecialchars($cv['eposta']); ?></p>
        <p><strong>Şehir:</strong> <?php echo htmlspecialchars($cv['sehir']); ?></p>
    </div>

    <h1>Eğitim</h1>
    <p><?php echo nl2br(htmlspecialchars($cv['egitim'])); ?></p>

    <h1>İş Deneyimi</h1>
    <p><?php echo nl2br(htmlspecialchars($cv['is_deneyimi'])); ?></p>

    <h1>Hobiler</h1>
    <p><?php echo nl2br(htmlspecialchars($cv['hobiler'])); ?></p>

    <h1>Bilgisayar Bilgisi</h1>
    <p><?php echo nl2br(htmlspecialchars($cv['bilgisayar_bilgisi'])); ?></p>
</div>

</body>
</html>