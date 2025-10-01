<?php
$isim = $_POST['isim'];
$email = $_POST['email'];
$mesaj = $_POST['mesaj'];

$to = "kaansecmen34@gmail.com";
$subject = "Site Üzerinden Yeni Mesaj";
$body = "İsim: $isim\nEmail: $email\nMesaj:\n$mesaj";

$headers = "From: $email";

if (mail($to, $subject, $body, $headers)) {
    echo "Mesajınız gönderildi.";
} else {
    echo "Mesaj gönderilemedi.";
}
?>
