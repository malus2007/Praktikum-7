<?php
require_once "koneksi.php";

// Mengambil seluruh data laptop
$sql = "SELECT * FROM laptop ORDER BY id ASC";

$stmt = $pdo->query($sql);

// Menggunakan fetchAll()
$dataLaptop = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Laptop</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            padding: 30px;
        }

        .container {
            max-width: 1100px;
            margin: auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
        }

        h2 {
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 12px;
            text-align: left;
        }

        th {
            background: #263f5b;
            color: white;
        }

        tr:nth-child(even) {
            background: #f2f5f8;
        }

        tr:hover {
            background: #e8f1fa;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Daftar Data Laptop</h2>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Merek</th>
                <th>Model</th>
                <th>Processor</th>
                <th>RAM (GB)</th>
                <th>Penyimpanan (GB)</th>
                <th>Harga (Rp)</th>
                <th>Tahun</th>
            </tr>
        </thead>

        <tbody>

            <?php if (count($dataLaptop) > 0): ?>

                <?php foreach ($dataLaptop as $laptop): ?>

                    <tr>
                        <td><?= htmlspecialchars($laptop['id']) ?></td>

                        <td><?= htmlspecialchars($laptop['merek']) ?></td>

                        <td><?= htmlspecialchars($laptop['model']) ?></td>

                        <td><?= htmlspecialchars($laptop['processor']) ?></td>

                        <td><?= htmlspecialchars($laptop['ram']) ?></td>

                        <td><?= htmlspecialchars($laptop['penyimpanan']) ?></td>

                        <td>
                            Rp <?= number_format(
                                (float)$laptop['harga'],
                                0,
                                ',',
                                '.'
                            ) ?>
                        </td>

                        <td><?= htmlspecialchars($laptop['tahun']) ?></td>
                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="8">
                        Belum ada data laptop.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

</body>
</html>