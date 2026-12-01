
<?php
$judul = $judul ?? "Aplikasi PHP Modular";
$module = $module ?? "home";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        <?= htmlspecialchars($judul, ENT_QUOTES, "UTF-8"); ?>
    </title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        .header {
            background: #123c69;
            color: white;
            padding: 20px 30px;
        }

        .header h2 {
            margin: 0;
        }

        .layout {
            display: flex;
            min-height: 75vh;
        }

        .sidebar {
            width: 220px;
            background: #1e293b;
            padding: 20px;
            flex-shrink: 0;
        }

        .content {
            flex: 1;
            padding: 30px;
            min-width: 0;
        }

        .footer {
            background: #123c69;
            color: white;
            text-align: center;
            padding: 15px;
        }

        .card {
            background: white;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 5px #00000010;
        }

        @media (max-width: 650px) {
            .layout {
                flex-direction: column;
            }

            .sidebar {
                width: 100%;
            }

            .content {
                padding: 18px;
            }
        }
    </style>
</head>

<body>

<header class="header">
    <h2>APLIKASI PHP MODULAR</h2>
    <p>Praktikum Pemrograman Web</p>
</header>
