<?php
    session_start();
        $username_terdaftar = "admin";
        $password_terdaftar = "admin";
        //cek apakah input telah diisi semua
        if(isset($_POST["username"]) and isset($_POST["password"])){
        //cek apakah user terdaftar
            if($_POST["username"]==$username_terdaftar and $_POST["password"]==$password_terdaftar){
                $_SESSION["berhasil_login"]=1;
                $_SESSION["username"]=$_POST["username"];
                $_SESSION["password"]=$_POST["password"];
                header("location:user-area.php");
            }else{
            echo "user dan password salah";
            echo "<p><a href='login.php'>Kembali</a></p>";
            }
        }else{
        echo"data tidak lengkap";
        echo "<p><a href='login.php'>Kembali</a></p>";
        }
?>