<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Tabel PHP</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        table {
            width: 80%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #f1f1f1;
        }
    </style>
</head>
<body>

    <h1>Data Pengguna</h1>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Usia</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // Data contoh (bisa dari database atau sumber lain)
            $users = [
                ['id' => 1, 'nama' => 'Alice Smith', 'email' => 'alice@example.com', 'usia' => 28],
                ['id' => 2, 'nama' => 'Bob Johnson', 'email' => 'bob@example.com', 'usia' => 35],
                ['id' => 3, 'nama' => 'Charlie Brown', 'email' => 'charlie@example.com', 'usia' => 22],
                ['id' => 4, 'nama' => 'Diana Prince', 'email' => 'diana@example.com', 'usia' => 30],
            ];

            // Loop untuk menampilkan data dalam tabel
            foreach ($users as $user) {
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['usia']) . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>