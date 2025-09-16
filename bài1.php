<?php

$xuat_ten = "";
if (isset($_POST["ten"]) && trim($_POST["ten"]) !== "") {
    $ten = htmlspecialchars(trim($_POST["ten"]), ENT_QUOTES, 'UTF-8');
    $xuat_ten = "Chào b?n " . $ten;
}
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Chao cac baSn</title>
</head>
<body>
<form action="vidu.php" method="post">
  <table border="1" width="300">
    <tr><td colspan="2" bgcolor="#336699"><strong>In loi chao</strong></td></tr>
    <tr>
      <td>Ho ten ban</td>
      <td><input type="text" name="ten" id="chao3" value="<?php if(isset($_POST['ten'])) echo htmlspecialchars($_POST['ten'], ENT_QUOTES,'UTF-8'); ?>" /></td>
    </tr>
    <tr>
      <td colspan="2"><label><?php echo $xuat_ten; ?></label></td>
    </tr>
    <tr>
      <td colspan="2" align="center"><input type="submit" value="Xuat" /></td>
    </tr>
  </table>
</form>
</body>
</html>
