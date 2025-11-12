<?php
$username = $_POST['username'];
$password = $_POST['pass'];
if ((($username == "joko") && ($password == "passjoko")) ||
    (($username == "kholis") && ($password == "kholis123"))) {
    echo "Login Berhasil";
} 
else {
    echo "Login Gagal";
}
?>