<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

$pesan = "";
$tipe_pesan = "";

// CREATE Lokasi
if (isset($_POST['simpan_lokasi'])) {
    $nama_gedung = mysqli_real_escape_string($conn, $_POST['nama_gedung']);
    $lantai      = mysqli_real_escape_string($conn, $_POST['lantai']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "INSERT INTO lokasi (nama_gedung, lantai, keterangan) VALUES ('$nama_gedung', '$lantai', '$keterangan')";
    if (mysqli_query($conn, $query)) {
        $pesan = "Data lokasi berhasil ditambahkan!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal menambah lokasi: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// UPDATE Lokasi
if (isset($_POST['update_lokasi'])) {
    $id_lokasi   = (int) $_POST['id_lokasi'];
    $nama_gedung = mysqli_real_escape_string($conn, $_POST['nama_gedung']);
    $lantai      = mysqli_real_escape_string($conn, $_POST['lantai']);
    $keterangan  = mysqli_real_escape_string($conn, $_POST['keterangan']);

    $query = "UPDATE lokasi SET nama_gedung='$nama_gedung', lantai='$lantai', keterangan='$keterangan' WHERE id_lokasi=$id_lokasi";
    if (mysqli_query($conn, $query)) {
        $pesan = "Data lokasi berhasil diperbarui!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal memperbarui lokasi: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// DELETE Lokasi
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if (mysqli_query($conn, "DELETE FROM lokasi WHERE id_lokasi=$id_hapus")) {
        $pesan = "Data lokasi berhasil dihapus!";
        $tipe_pesan = "warning";
    } else {
        $pesan = "Gagal menghapus lokasi: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// READ Lokasi
$hasil_lokasi = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY id_lokasi DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Lokasi | SIM-INFRA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <?php include 'includes/navbar.php'; ?>

    <div class="container my-4">
        <?php if ($pesan != "") : ?>
            <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show">
                <?= $pesan; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="card border-0 shadow-sm">
            <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center">
                <h5 class="mb-0 fw-bold">Daftar Lokasi & Gedung</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahLokasi">
                    + Tambah Lokasi Baru
                </button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Nama Gedung</th>
                            <th>Lantai</th>
                            <th>Keterangan Area</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; while ($row = mysqli_fetch_assoc($hasil_lokasi)) : ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-semibold"><?= htmlspecialchars($row['nama_gedung']); ?></td>
                            <td><?= htmlspecialchars($row['lantai']); ?></td>
                            <td><?= htmlspecialchars($row['keterangan']); ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditLokasi<?= $row['id_lokasi']; ?>">Edit</button>
                                <a href="lokasi.php?hapus=<?= $row['id_lokasi']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus lokasi ini? Semua aset di lokasi ini juga akan terhapus!')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Edit Lokasi -->
                        <div class="modal fade" id="modalEditLokasi<?= $row['id_lokasi']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Edit Lokasi</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_lokasi" value="<?= $row['id_lokasi']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Nama Gedung</label>
                                                <input type="text" name="nama_gedung" class="form-control" value="<?= htmlspecialchars($row['nama_gedung']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Lantai</label>
                                                <input type="text" name="lantai" class="form-control" value="<?= htmlspecialchars($row['lantai']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Keterangan</label>
                                                <textarea name="keterangan" class="form-control" rows="3"><?= htmlspecialchars($row['keterangan']); ?></textarea>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="update_lokasi" class="btn btn-primary">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Tambah Lokasi -->
    <div class="modal fade" id="modalTambahLokasi" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Tambah Lokasi Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Nama Gedung</label>
                            <input type="text" name="nama_gedung" class="form-control" placeholder="Contoh: Gedung Laboratorium Terpadu" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Lantai</label>
                            <input type="text" name="lantai" class="form-control" placeholder="Contoh: Lantai 2" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Keterangan</label>
                            <textarea name="keterangan" class="form-control" rows="3" placeholder="Deskripsi ruangan/area..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_lokasi" class="btn btn-primary">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
