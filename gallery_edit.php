<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";
include "upload_foto.php";

if (!isset($_SESSION['username'])) {
    header("location:login.php");
    exit;
}

if (!isset($_GET['id'])) {
    header("location:admin.php?page=gallery");
    exit;
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT * FROM gallery WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (isset($_POST['update'])) {
    $deskripsi = $_POST['deskripsi'];
    $gambar = $data['gambar'];

    if ($_FILES['gambar']['name'] != '') {
        $upload = upload_foto($_FILES['gambar']);
        if ($upload['status']) {
            if ($gambar_lama != '') {
                unlink("img/" . $gambar_lama);
            }
            $gambar = $upload['message'];
        } else {
            echo "<script>alert('{$upload['message']}')</script>";
        }
    }

   $stmt->bind_param("ssi", $deskripsi, $gambar, $id);
    $stmt->execute();

    echo "<script>location='admin.php?page=gallery'</script>";
}
?>

<div class="container">
    <h4 class="mb-3">Edit Gallery</h4>

    <form method="post" enctype="multipart/form-data">
        <div class="mb-3">
            <label>Deskripsi</label>
            <input type="text" name="deskripsi"
                   class="form-control"
                   value="<?= $data['deskripsi'] ?>" required>
        </div>

        <div class="mb-3">
            <label>Gambar</label><br>
            <img src="img/<?= $data['gambar'] ?>" width="150" class="mb-2">
            <input type="file" name="gambar" class="form-control">
        </div>

        <button name="update" class="btn btn-primary">Update</button>
        <a href="admin.php?page=gallery" class="btn btn-secondary">Batal</a>
    </form>
</div>