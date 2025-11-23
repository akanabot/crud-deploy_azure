<?php include 'db.php'; ?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h2>Daftar Karyawan PT Sentosa</h2>
    <a href="create.php" class="btn btn-primary mb-3">Tambah Data (+)</a>
    
    <table class="table table-bordered">
<thead>
    <tr>
        <th>Nama</th>
        <th>Alamat</th>
        <th>Jabatan</th>
        <th>No. Telp</th>
        <th>Aksi</th> </tr>
</thead>
        <tbody>
            <?php
            $sql = "SELECT * FROM karyawan";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                while($row = $result->fetch_assoc()) {
                    echo "<tr>
                        <td>" . $row["nama"] . "</td>
                        <td>" . $row["alamat"] . "</td>
                        <td>" . $row["jabatan"] . "</td>
                        <td>
                            <a href='update.php?id=".$row["id"]."' class='btn btn-warning btn-sm'>Edit</a>
                            <a href='delete.php?id=".$row["id"]."' class='btn btn-danger btn-sm'>Hapus</a>
                        </td>
                    </tr>";
                }
            } else {
                echo "<tr><td colspan='4'>Tidak ada data</td></tr>";
            }
            ?>
        </tbody>
    </table>
</body>
</html>