<?php
$shopName = 'MyShop Laptop';
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($shopName, ENT_QUOTES, 'UTF-8') ?></title>
    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f5f7;
            color: #243746;
        }
        main {
            max-width: 800px;
            margin: 80px auto;
            padding: 32px;
            background: white;
            border-radius: 10px;
            border-top: 5px solid #2874a6;
        }
        h1 { margin-top: 0; }
        @media (max-width: 860px) {
            main { margin: 24px 16px; }
        }
    </style>
</head>
<body>
    <main>
        <h1><?= htmlspecialchars($shopName, ENT_QUOTES, 'UTF-8') ?></h1>
        <p>Website bán laptop và phụ kiện.</p>
        <p>Nguyễn Vũ Trường Sơn · Lập trình Web 1</p>
        <p><a href="admin/">Vào trang quản trị</a></p>
    </main>
</body>
</html>