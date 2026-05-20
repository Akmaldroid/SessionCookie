<?php session_start();
    unset($_SESSION["berhasil_login"]);
    unset($_SESSION["username"]);
    unset($_SESSION["password"]);

    session_destroy();
    echo "Anda berhasil logout! Silahkan login <a href='login.php'>disini</a>";
?>