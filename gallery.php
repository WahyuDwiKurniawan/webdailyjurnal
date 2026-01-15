<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
include "koneksi.php";
include "upload_foto.php";


if (isset($_POST['search'])) {
    $no = 1;
    $key = $_POST['search'];

    $sql = "SELECT * FROM gallery 
            WHERE deskripsi LIKE '%$key%' 
            ORDER BY tanggal DESC";
    $q = $conn->query($sql);

    while ($row = $q->fetch_assoc()) {
        echo "
        <tr style='vertical-align:top'>
            <td width='5%'>$no</td>

            <td width='40%'>
                <strong>{$row['deskripsi']}</strong><br>
                <small class='text-muted'>
                    pada : {$row['tanggal']}<br>
                    oleh : {$row['username']}
                </small>
            </td>

            <td width='40%' class='text-end'>
                <img src='img/{$row['gambar']}'
                     class='img-fluid rounded shadow'
                     style='max-height:260px'>
            </td>

            <td width='15%' class='text-center'>
                <a href='admin.php?page=gallery_edit&id={$row['id']}'
                   class='btn btn-success btn-sm rounded-circle mb-2'>
                    <i class='bi bi-pencil'></i>
                </a>

                <form method='post'>
                    <input type='hidden' name='id' value='{$row['id']}'>
                    <input type='hidden' name='gambar_lama' value='{$row['gambar']}'>
                    <button name='hapus'
                        onclick=\"return confirm('Hapus data?')\"
                        class='btn btn-danger btn-sm rounded-circle'>
                        <i class='bi bi-x'></i>
                    </button>
                </form>
            </td>
        </tr>";
        $no++;
    }
    exit;
}
?>

<div class="container">
    <div class="row mb-2">
        <div class="col-md-6">
            <button class="btn btn-secondary mb-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                + Tambah Gallery
            </button>
        </div>
        <div class="col-md-6">
            <input type="text" id="search" class="form-control" placeholder="Cari Gallery...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead class="table-dark">
            <tr>
                <th width="5%">No</th>
                <th width="40%">Deskripsi</th>
                <th width="40%" class="text-end">Gambar</th>
                <th width="15%" class="text-center">Aksi</th>
            </tr>
            </thead>
            <tbody id="result"></tbody>
        </table>
    </div>
</div>

<div class="modal fade" id="modalTambah">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Tambah Gallery</h5>
                    <button class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label>Deskripsi</label>
                        <input type="text" name="deskripsi" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Gambar</label>
                        <input type="file" name="gambar" class="form-control" required>
                    </div>
                </div>

                <div class="modal-footer">
                    <button name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
$(function () {
    function loadData(key='') {
        $.post("gallery.php", {search:key}, function (data) {
            $("#result").html(data);
        });
    }
    loadData();

    $("#search").keyup(function () {
        let k = $(this).val();
        if (k.length >= 3 || k.length === 0) loadData(k);
    });
});
</script>

<?php
if (isset($_POST['simpan'])) {
    $deskripsi = $_POST['deskripsi'];
    $username = $_SESSION['username'];
    $gambar = '';

    if ($_FILES['gambar']['name'] != '') {
        $up = upload_foto($_FILES['gambar']);
        if ($up['status']) $gambar = $up['message'];
        else { echo "<script>alert('{$up['message']}')</script>"; exit; }
    }

    $stmt = $conn->prepare(
        "INSERT INTO gallery (deskripsi,gambar,tanggal,username)
         VALUES (?,?,NOW(),?)"
    );
    $stmt->bind_param("sss",$deskripsi,$gambar,$username);
    $stmt->execute();

    echo "<script>location='admin.php?page=gallery'</script>";
}

if (isset($_POST['hapus'])) {
    if ($_POST['gambar_lama']!='') unlink("img/".$_POST['gambar_lama']);

    $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
    $stmt->bind_param("i",$_POST['id']);
    $stmt->execute();

    echo "<script>location='admin.php?page=gallery'</script>";
}
?>