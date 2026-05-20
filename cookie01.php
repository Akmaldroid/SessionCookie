<?php
    $value = "akmal.ags";
    $value2 = "Akmal Agus";
    setcookie("username", $value);
    setcookie("namalengkap", $value2, time() +3600); // 1 jam
    echo "<h1>Ini adalah halaman percobaan cookie</h1>";
    echo "<h2>Klik <a href='cookie02.php'>disini</a> untuk pemeriksaan cookie</h2>";
?>