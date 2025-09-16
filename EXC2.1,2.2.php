<?php
session_start();

// Khoi tao bien
$ten_san_pham = '';
$gia = '';
$chiet_khau = '';
$gia_f = $giamgia_f = $giacuoi_f = '';

// Xu ly khi submit
if (!empty($_POST)) {
    $ten_san_pham = isset($_POST['ten_san_pham']) ? trim($_POST['ten_san_pham']) : '';
    $gia = isset($_POST['gia']) ? (float) $_POST['gia'] : 0;
    $chiet_khau = isset($_POST['chiet_khau']) ? (float) $_POST['chiet_khau'] : 0;

    $giamgia = $gia * $chiet_khau / 100;
    $giacuoi = $gia - $giamgia;

    $gia_f = number_format($gia, 0, ',', '.');
    $giamgia_f = number_format($giamgia, 0, ',', '.');
    $giacuoi_f = number_format($giacuoi, 0, ',', '.');
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tinh chiet khau san pham</title>
    <style>
        body { font-family: Arial; margin: 40px; }
        form { background: #f4f4f4; padding: 20px; width: 420px; border-radius: 8px; }
        input[type=text], input[type=number] { width: 100%; padding: 8px; margin: 5px 0; box-sizing: border-box; }
        input[type=submit] { padding: 10px 20px; background: #3366cc; color: #fff; border: none; border-radius: 5px; cursor: pointer; }
        input[type=submit]:hover { background: #003399; }
        .result { background: #e8ffe8; padding: 15px; margin-top: 20px; width: 420px; border-radius: 8px; }
        label{display:block;margin-top:8px;}
    </style>
</head>
<body>
    <h2>Tinh chiet khau san pham</h2>

    <form method="post" action="">
        <label>Ten san pham:</label>
        <input type="text" name="ten_san_pham" required
               value="<?php echo htmlspecialchars($ten_san_pham, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Gia goc (VND):</label>
        <input type="number" step="0.01" name="gia" required
               value="<?php echo htmlspecialchars($gia, ENT_QUOTES, 'UTF-8'); ?>">

        <label>Chiet khau (%):</label>
        <input type="number" step="0.01" name="chiet_khau" required
               value="<?php echo htmlspecialchars($chiet_khau, ENT_QUOTES, 'UTF-8'); ?>">

        <br><br>
        <input type="submit" value="Tinh chiet khau">
    </form>

    <?php if (!empty($_POST)) { ?>
    <div class="result">
        <p><strong>Ten san pham:</strong> <?php echo htmlspecialchars($ten_san_pham, ENT_QUOTES, 'UTF-8'); ?></p>
        <p><strong>Gia goc:</strong> <?php echo $gia_f; ?> VND</p>
        <p><strong>Chiet khau:</strong> <?php echo $chiet_khau; ?> %</p>
        <p><strong>So tien giam gia:</strong> <?php echo $giamgia_f; ?> VND</p>
        <p><strong>Gia sau khi giam:</strong> <?php echo $giacuoi_f; ?> VND</p>
    </div>
    <?php } ?>
</body>
</html>
