<?php
include "koneksi.php";

$keyword = $_POST['keyword'] ?? '';
$no = 1;

if ($keyword != '') {
    $sql = "SELECT * FROM article 
            WHERE judul LIKE ? 
               OR isi LIKE ? 
               OR tanggal LIKE ? 
               OR username LIKE ?
            ORDER BY tanggal DESC";
    $stmt = $conn->prepare($sql);
    $search = "%$keyword%";
    $stmt->bind_param("ssss", $search, $search, $search, $search);
} else {
    $sql = "SELECT * FROM article ORDER BY tanggal DESC";
    $stmt = $conn->prepare($sql);
}

$stmt->execute();
$hasil = $stmt->get_result();

while ($row = $hasil->fetch_assoc()) {
?>
<tr>
    <td><?= $no++; ?></td>

    <td>
        <strong><?= htmlspecialchars($row["judul"]); ?></strong>
        <br>pada : <?= $row["tanggal"]; ?>
        <br>oleh : <?= htmlspecialchars($row["username"]); ?>
    </td>

    <td><?= substr(strip_tags($row["isi"]), 0, 150); ?>...</td>

    <td>
        <?php if ($row["gambar"] != '' && file_exists("img/".$row["gambar"])) { ?>
            <img src="img/<?= $row["gambar"]; ?>" class="img-fluid" width="100">
        <?php } else { ?>
            <span class="text-muted">Tidak ada gambar</span>
        <?php } ?>
    </td>

    <td>
        <a href="#" class="badge rounded-pill text-bg-success"
           data-bs-toggle="modal"
           data-bs-target="#modalEdit<?= $row["id"]; ?>">
            <i class="bi bi-pencil"></i>
        </a>

        <a href="#" class="badge rounded-pill text-bg-danger"
           data-bs-toggle="modal"
           data-bs-target="#modalHapus<?= $row["id"]; ?>">
            <i class="bi bi-x-circle"></i>
        </a>
    </td>
</tr>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit<?= $row["id"]; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post" enctype="multipart/form-data">
                <div class="modal-header">
                    <h5 class="modal-title">Edit Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" value="<?= $row["id"]; ?>">
                    <input type="hidden" name="gambar_lama" value="<?= $row["gambar"]; ?>">

                    <div class="mb-2">
                        <label>Judul</label>
                        <input type="text" name="judul" class="form-control" value="<?= $row["judul"]; ?>" required>
                    </div>

                    <div class="mb-2">
                        <label>Isi</label>
                        <textarea name="isi" class="form-control" required><?= $row["isi"]; ?></textarea>
                    </div>

                    <div class="mb-2">
                        <label>Ganti Gambar</label>
                        <input type="file" name="gambar" class="form-control">
                    </div>

                    <?php if ($row["gambar"] != '') { ?>
                        <img src="img/<?= $row["gambar"]; ?>" class="img-fluid mt-2" width="120">
                    <?php } ?>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="simpan" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAPUS -->
<div class="modal fade" id="modalHapus<?= $row["id"]; ?>" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <form method="post">
                <div class="modal-header">
                    <h5 class="modal-title">Hapus Article</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    Yakin hapus <strong><?= $row["judul"]; ?></strong>?
                    <input type="hidden" name="id" value="<?= $row["id"]; ?>">
                    <input type="hidden" name="gambar" value="<?= $row["gambar"]; ?>">
                </div>
                <div class="modal-footer">
                    <button type="submit" name="hapus" class="btn btn-danger">Hapus</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php } ?>
