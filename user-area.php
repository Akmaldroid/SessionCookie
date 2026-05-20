<?php
    session_start();
    if(!isset($_SESSION["berhasil_login"])and !isset($_SESSION["username"]) and !isset($_SESSION["password"])) {
        die("Anda belum login! Silahkan login <a href='login.php'>disini</a>");
    }else {
        echo "Selamat datang, ".$_SESSION["username"]."!";
        echo "<p><a href='logout.php'>Logout</a></p>";
    }
?>