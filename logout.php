<?php 
session_start();
session_destroy();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Logout Berhasil</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            margin-top: 20vh;
            background: white;
            padding: 20px;
            display: inline-block;
            border-radius: 10px;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            color: #333;
        }
        p {
            color: #666;
        }
        .loading {
            width: 40px;
            height: 40px;
            border: 4px solid #3498db;
            border-top: 4px solid transparent;
            border-radius: 50%;
            margin: 10px auto;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
    <meta http-equiv='refresh' content='3; url=index.php'>
</head>
<body>
    <div class="container">
        <h2>Logout Berhasil</h2>
        <p>Anda akan dialihkan ke halaman utama dalam 3 detik...</p>
        <div class="loading"></div>
    </div>
</body>
</html>
