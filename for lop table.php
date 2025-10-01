<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contoh Tabel PHP dengan For Loop</title>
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

    <h1>Data Pengguna </h1>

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
            // Data contoh
            $users = [
                ['id' => 1, 'nama' => 'Alice Smith', 'email' => 'alice@example.com', 'usia' => 28],
                ['id' => 2, 'nama' => 'Bob Johnson', 'email' => 'bob@example.com', 'usia' => 35],
                ['id' => 3, 'nama' => 'Charlie Brown', 'email' => 'charlie@example.com', 'usia' => 22],
                ['id' => 4, 'nama' => 'Diana Prince', 'email' => 'diana@example.com', 'usia' => 30],
            ];

            // Dapatkan jumlah total elemen dalam array
            $totalUsers = count($users);

            // Perulangan for
            // Inisialisasi: $i = 0 (mulai dari indeks pertama)
            // Kondisi: $i < $totalUsers (lanjutkan selama indeks kurang dari total)
            // Increment: $i++ (tingkatkan indeks setelah setiap iterasi)
            for ($i = 0; $i < $totalUsers; $i++) {
                $user = $users[$i]; // Ambil data pengguna berdasarkan indeks
                echo "<tr>";
                echo "<td>" . htmlspecialchars($user['id']) . "</td>";
                echo "<td>" . htmlspecialchars($user['nama']) . "</td>";
                echo "<td>" . htmlspecialchars($user['email']) . "</td>";
                echo "<td>" . htmlspecialchars($user['usia']) . "</td>";
                echo "</tr>";
            }

            // Optional: Penanganan jika array kosong
            if ($totalUsers === 0) {
                echo "<tr><td colspan='4'>Tidak ada data pengguna.</td></tr>";
            }
            ?>
        </tbody>
    </table>

</body>
</html>