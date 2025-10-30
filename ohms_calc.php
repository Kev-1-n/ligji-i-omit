<?php
$V = $_POST["voltazhi"];
$I = $_POST["rryma"];
$R = $_POST["rezistenca"];

echo "<!DOCTYPE html><html lang='sq'><head><meta charset='UTF-8'><title>Rezultati</title>
<style>
body { font-family: Arial, sans-serif; background: #f7f7f7; display: flex; justify-content: center; align-items: center; height: 100vh; }
.container { background: white; padding: 25px 35px; border-radius: 10px; box-shadow: 0 0 15px rgba(0,0,0,0.1); width: 350px; }
.result { background: #eef7ee; border-left: 4px solid #28a745; padding: 10px; margin-top: 15px; }
a { display:block; margin-top:10px; text-decoration:none; color:#0078d7; text-align:center; }
a:hover { text-decoration:underline; }
</style></head><body><div class='container'>";

if (empty($V) && !empty($I) && !empty($R)) {
    $V = $I * $R;
    echo "<div class='result'>Voltazhi (V) = <strong>$V volt</strong></div>";
} elseif (empty($I) && !empty($V) && !empty($R)) {
    $I = $V / $R;
    echo "<div class='result'>Rryma (I) = <strong>$I amper</strong></div>";
} elseif (empty($R) && !empty($V) && !empty($I)) {
    $R = $V / $I;
    echo "<div class='result'>Rezistenca (R) = <strong>$R ohm</strong></div>";
} else {
    echo "<div class='result' style='background:#fff3cd; border-left-color:#ffc107;'>Duhet të lësh bosh saktësisht një vlerë për ta llogaritur.</div>";
}

echo "<a href='ohms_form.html'>⟵ Kthehu mbrapa</a></div></body></html>";
?>
