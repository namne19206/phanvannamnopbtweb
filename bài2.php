<?php
$nghiem = "";
if (isset($_POST["a"]) && isset($_POST["b"])) {
    $a = floatval($_POST["a"]);
    $b = floatval($_POST["b"]);
    if ($a == 0) {
        if ($b == 0) $nghiem = "Phýõng trinh co vo so nghiem";
        else $nghiem = "Phuong trinh vo nghiem";
    } else {
        $x = -$b / $a;
        $nghiem = "x = " . round($x, 2);
    }
}
?>
<!doctype html>
<html>
<head><meta charset="utf-8"><title>Giai PT bac 1</title></head>
<body>
<form action="" method="post">
  <table border="1">
    <tr><th colspan="3">Giai phuong trinh bac 1</th></tr>
    <tr>
      <td>Phuong trinh</td>
      <td><input name="a" type="text" value="<?php echo isset($_POST['a'])?htmlspecialchars($_POST['a']):'';?>" /> X +</td>
      <td><input name="b" type="text" value="<?php echo isset($_POST['b'])?htmlspecialchars($_POST['b']):'';?>" /> = 0</td>
    </tr>
    <tr>
      <td colspan="3">Nghiem: <input type="text" value="<?php echo $nghiem;?>" readonly /></td>
    </tr>
    <tr><td colspan="3" align="center"><input type="submit" value="Gi?i" /></td></tr>
  </table>
</form>
</body>
</html>
