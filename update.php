<?php
include 'db.php';


$id = $_GET['id'];


$sql = "SELECT * FROM karyawan WHERE id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();


if (isset($_POST['update'])) {
    $nama = $_POST['nama'];
    $alamat = $_POST['alamat'];
    $jabatan = $_POST['jabatan'];
    $no_telp = $_POST['no_telp'];

    $sql_update = "UPDATE karyawan SET nama='$nama', alamat='$alamat', jabatan='$jabatan', no_telp='$no_telp' WHERE id=$id";
    
    if ($conn->query($sql_update) === TRUE) {
        header("Location: index.php");
    } else {
        echo "Error updating record: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Karyawan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">
    <h3>Edit Data Karyawan</h3>
    <form method="POST">
        <div class="mb-3">
            <label>Nama Lengkap</label>
            <input type="text" name="nama" class="form-control" value="<?php echo $row['nama']; ?>" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control" required><?php echo $row['alamat']; ?></textarea>
        </div>
        <div class="mb-3">
            <label>Jabatan</label>
            <input type="text" name="jabatan" class="form-control" value="<?php echo $row['jabatan']; ?>" required>
        </div>
        <div class="mb-3">
            <label>No. Telepon</label>
            <input type="text" name="no_telp" class="form-control" value="<?php echo $row['no_telp']; ?>" required>
        </div>
        <button type="submit" name="update" class="btn btn-primary">Update Data</button>
        <a href="index.php" class="btn btn-secondary">Batal</a>
    </form>
</body>
</html>