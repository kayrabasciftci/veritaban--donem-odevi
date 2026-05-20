<?php
include 'baglanti.php';

$id = $_GET['id'] ?? 1;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $ad_soyad = $_POST['ad_soyad'];
    $telefon = $_POST['telefon'];
    $eposta = $_POST['eposta'];
    $sehir = $_POST['sehir'];
    $egitim = $_POST['egitim'];
    $is_deneyimi = $_POST['is_deneyimi'];
    $hobiler = $_POST['hobiler'];
    $bilgisayar_bilgisi = $_POST['bilgisayar_bilgisi'];

    $guncelleSorgu = $db->prepare("UPDATE cv_bilgileri SET 
        ad_soyad = ?, telefon = ?, eposta = ?, sehir = ?, egitim = ?, is_deneyimi = ?, hobiler = ?, bilgisayar_bilgisi = ? 
        WHERE id = ?");
    
    $guncelleSorgu->execute([$ad_soyad, $telefon, $eposta, $sehir, $egitim, $is_deneyimi, $hobiler, $bilgisayar_bilgisi, $id]);
    
    header("Location: index.php");
    exit;
}

$sorgu = $db->prepare("SELECT * FROM cv_bilgileri WHERE id = ?");
$sorgu->execute([$id]);
$cv = $sorgu->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <title>CV Güncelleme Paneli</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 20px; }
        .form-kutusu { background: white; padding: 25px; max-width: 500px; margin: auto; border: 1px solid #ccc; border-radius: 5px; }
        .form-grup { margin-bottom: 15px; }
        .form-grup label { display: block; font-weight: bold; margin-bottom: 5px; }
        .form-grup input, .form-grup textarea { width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; }
        .btn-kaydet { background: #007bff; color: white; padding: 10px 15px; border: none; border-radius: 5px; cursor: pointer; width: 100%; font-size: 16px; }
    </style>
</head>
<body>

<div class="form-kutusu">
    <h2>CV Düzenleme Paneli</h2>
    <form action="" method="POST">
        <div class="form-grup">
            <label>Ad Soyad:</label>
            <input type="text" name="ad_soyad" value="<?php echo htmlspecialchars($cv['ad_soyad']); ?>" required>
        </div>
        <div class="form-grup">
            <label>Telefon:</label>
            <input type="text" name="telefon" value="<?php echo htmlspecialchars($cv['telefon']); ?>">
        </div>
        <div class="form-grup">
            <label>E-posta:</label>
            <input type="email" name="eposta" value="<?php echo htmlspecialchars($cv['eposta']); ?>">
        </div>
        <div class="form-grup">
            <label>Şehir:</label>
            <input type="text" name="sehir" value="<?php echo htmlspecialchars($cv['sehir']); ?>">
        </div>
        <div class="form-grup">
            <label>Eğitim:</label>
            <textarea name="egitim" rows="3"><?php echo htmlspecialchars($cv['egitim']); ?></textarea>
        </div>
        <div class="form-grup">
            <label>İş Deneyimi:</label>
            <textarea name="is_deneyimi" rows="3"><?php echo htmlspecialchars($cv['is_deneyimi']); ?></textarea>
        </div>
        <div class="form-grup">
            <label>Hobiler:</label>
            <textarea name="hobiler" rows="2"><?php echo htmlspecialchars($cv['hobiler']); ?></textarea>
        </div>
        <div class="form-grup">
            <label>Bilgisayar Bilgisi:</label>
            <textarea name="bilgisayar_bilgisi" rows="3"><?php echo htmlspecialchars($cv['bilgisayar_bilgisi']); ?></textarea>
        </div>
        <button type="submit" class="btn-kaydet">Değişiklikleri Veritabanına Kaydet</button>
    </form>
</div>

</body>
</html>Değişiklikleri Veritabanına Kaydet</button><br> </form><br></div><br></body><br></html><br>