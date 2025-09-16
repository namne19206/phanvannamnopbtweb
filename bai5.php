<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" 
    "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Giai phuong trinh bac 2</title>
</head>

<body>
<?php
// Gi?i phýõng tr?nh b?c 1
function giai_pt_bac_1($a, $b) {
    if ($a == 0) {
        if ($b == 0)
            $nghiem = "Phuong trinh co vo so nghiem";
        else
            $nghiem = "Phuong trinh vo nghiem";
    } else {
        $nghiem = "x = " . round((-$b / $a), 2);
    }
    return $nghiem;
}

// Gi?i phýõng tr?nh b?c 2
function giai_pt_bac_2($a, $b, $c) {
    if ($a == 0) {
        $nghiem = giai_pt_bac_1($b, $c);
    } else {
        $delta = pow($b, 2) - 4 * $a * $c;
        if ($delta < 0) {
            $nghiem = "Phuong trinh vo nghiem";
        } elseif ($delta == 0) {
            $nghiem = "Phuong trinh co nghiem kep x1 = x2 = " . (-$b / (2 * $a));
        } else {
            $can = sqrt($delta);
            $x1 = (-$b + $can) / (2 * $a);
            $x2 = (-$b - $can) / (2 * $a);
            $nghiem = "Phuong trinh co 2 nghiem phan biet: x1 = " . round($x1, 2) . ", x2 = " . round($x2, 2);
        }
    }
    return $nghiem;
}

if (isset($_POST["a"]) && isset($_POST["b"]) && isset($_POST["c"])) {
    $a = (float)$_POST["a"];
    $b = (float)$_POST["b"];
    $c = (float)$_POST["c"];
    $nghiem = giai_pt_bac_2($a, $b, $c);
}
?>

<form action="" method="post">
<table width="806" border="1">
  <tr>
    <td colspan="4" bgcolor="#336699">
      <strong>Giai phuong trinh bac 2</strong>
    </td>
  </tr>
  <tr>
    <td width="83">Phuong trinh</td>
    <td width="236"><input name="a" type="text" value="<?php if(isset($a)) echo $a; ?>" /> X^2 +</td>
    <td width="218"><input type="text" name="b" value="<?php if(isset($b)) echo $b; ?>" /> X +</td>
    <td width="241"><input type="text" name="c" value="<?php if(isset($c)) echo $c; ?>" /> = 0</td>
  </tr>
  <tr>
    <td colspan="4">
      Nghiem:
      <input name="textfield2" type="text" id="textfield2" size="60"
             value="<?php if (isset($nghiem)) echo $nghiem; ?>" />
    </td>
  </tr>
  <tr>
    <td colspan="4" align="center" valign="middle">
      <input type="submit" name="chao" id="chao" value="Xuat" />
    </td>
  </tr>
</table>
</form>
</body>
</html>
