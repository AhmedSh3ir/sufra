<?php
$host = "localhost";
$user = "root";
$pass = "";
$db   = "sufra_db";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    echo '<!doctype html><html lang="ar" dir="rtl"><head><meta charset="utf-8">'
        . '<title>خطأ في الاتصال</title>'
        . '<style>body{font-family:Tahoma,Arial;background:#12141a;color:#eee;display:flex;'
        . 'align-items:center;justify-content:center;height:100vh;margin:0}'
        . '.box{max-width:600px;padding:30px;border:1px solid #2b2f3a;border-radius:16px;background:#191c24}'
        . 'code{background:#0d0f14;padding:2px 6px;border-radius:6px;color:#ffcf6b}</style></head><body>'
        . '<div class="box"><h2>مش قادر أتصل بقاعدة البيانات</h2>'
        . '<p>شغّل MySQL من لوحة XAMPP، وبعدين استورد <code>sql/schema.sql</code> '
        . 'و<code>sql/seed.sql</code> من phpMyAdmin.</p>'
        . '<p style="color:#9aa0ad">' . mysqli_connect_error() . '</p>'
        . '</div></body></html>';
    exit;
}

mysqli_set_charset($conn, "utf8mb4");
