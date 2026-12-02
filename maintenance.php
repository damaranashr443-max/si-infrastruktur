<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}
include 'config/koneksi.php';

$pesan = "";
$tipe_pesan = "";

// CREATE Laporan Maintenance
if (isset($_POST['simpan_laporan'])) {
    $id_aset             = (int) $_POST['id_aset'];
    $id_user             = (int) $_POST['id_user'];
    $tgl_lapor           = mysqli_real_escape_string($conn, $_POST['tgl_lapor']);
    $deskripsi_kerusakan = mysqli_real_escape_string($conn, $_POST['deskripsi_kerusakan']);
    $status_perbaikan    = mysqli_real_escape_string($conn, $_POST['status_perbaikan']);
    $biaya_perbaikan     = (float) $_POST['biaya_perbaikan'];

    $query = "INSERT INTO laporan_maintenance (id_aset, id_user, tgl_lapor, deskripsi_kerusakan, status_perbaikan, biaya_perbaikan) 
              VALUES ('$id_aset', '$id_user', '$tgl_lapor', '$deskripsi_kerusakan', '$status_perbaikan', '$biaya_perbaikan')";

    if (mysqli_query($conn, $query)) {
        // Jika laporan baru dibuat dan belum selesai, otomatis tandai aset menjadi Rusak Ringan jika sebelumnya Baik
        if ($status_perbaikan != 'Selesai') {
            mysqli_query($conn, "UPDATE aset_infrastruktur SET kondisi='Rusak Ringan' WHERE id_aset=$id_aset AND kondisi='Baik'");
        }
        $pesan = "Laporan kerusakan berhasil dibuat!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal membuat laporan: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// UPDATE Status & Biaya Maintenance
if (isset($_POST['update_laporan'])) {
    $id_laporan          = (int) $_POST['id_laporan'];
    $id_aset             = (int) $_POST['id_aset'];
    $id_user             = (int) $_POST['id_user'];
    $deskripsi_kerusakan = mysqli_real_escape_string($conn, $_POST['deskripsi_kerusakan']);
    $status_perbaikan    = mysqli_real_escape_string($conn, $_POST['status_perbaikan']);
    $biaya_perbaikan     = (float) $_POST['biaya_perbaikan'];

    $query = "UPDATE laporan_maintenance SET 
              id_user='$id_user', deskripsi_kerusakan='$deskripsi_kerusakan', 
              status_perbaikan='$status_perbaikan', biaya_perbaikan='$biaya_perbaikan' 
              WHERE id_laporan=$id_laporan";

    if (mysqli_query($conn, $query)) {
        // Sinkronisasi otomatis: Jika status Selesai, kondisi aset kembali 'Baik'
        if ($status_perbaikan == 'Selesai') {
            mysqli_query($conn, "UPDATE aset_infrastruktur SET kondisi='Baik' WHERE id_aset=$id_aset");
        }
        $pesan = "Status perbaikan berhasil diperbarui!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal memperbarui laporan: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// DELETE Laporan
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    if (mysqli_query($conn, "DELETE FROM laporan_maintenance WHERE id_laporan=$id_hapus")) {
        $pesan = "Laporan maintenance berhasil dihapus!";
        $tipe_pesan = "warning";
    } else {
        $pesan = "Gagal menghapus laporan: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// Data dropdown aset & teknisi
$list_aset = [];
$q_aset = mysqli_query($conn, "SELECT id_aset, kode_aset, nama_aset FROM aset_infrastruktur ORDER BY nama_aset ASC");
while ($a = mysqli_fetch_assoc($q_aset)) $list_aset[] = $a;

$list_user = [];
$q_user = mysqli_query($conn, "SELECT id_user, nama, role FROM users ORDER BY nama ASC");
while ($u = mysqli_fetch_assoc($q_user)) $list_user[] = $u;

// READ Laporan (JOIN 3 Tabel: laporan_maintenance, aset_infrastruktur, users)
$query_laporan = "SELECT lm.*, ai.kode_aset, ai.nama_aset, u.nama AS nama_teknisi 
                  FROM laporan_maintenance lm
                  JOIN aset_infrastruktur ai ON lm.id_aset = ai.id_aset
                  JOIN users u ON lm.id_user = u.id_user
                  ORDER BY lm.id_laporan DESC";
$hasil_laporan = mysqli_query($conn, $query_laporan);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Maintenance | SIM-INFRA</title>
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
                <h5 class="mb-0 fw-bold">Tiket Laporan Kerusakan & Maintenance</h5>
                <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#modalTambahLaporan">
                    + Buat Laporan Kerusakan
                </button>
            </div>
            <div class="card-body table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Aset Infrastruktur</th>
                            <th>Deskripsi Kerusakan</th>
                            <th>Teknisi PJ</th>
                            <th>Status</th>
                            <th>Biaya</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($hasil_laporan)) : 
                            $badge = "bg-secondary";
                            if ($row['status_perbaikan'] == 'Pending') $badge = "bg-danger";
                            if ($row['status_perbaikan'] == 'Proses') $badge = "bg-warning text-dark";
                            if ($row['status_perbaikan'] == 'Selesai') $badge = "bg-success";
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td><?= $row['tgl_lapor']; ?></td>
                            <td>
                                <div class="fw-semibold"><?= htmlspecialchars($row['nama_aset']); ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['kode_aset']); ?></small>
                            </td>
                            <td><?= htmlspecialchars($row['deskripsi_kerusakan']); ?></td>
                            <td><?= htmlspecialchars($row['nama_teknisi']); ?></td>
                            <td><span class="badge <?= $badge; ?>"><?= $row['status_perbaikan']; ?></span></td>
                            <td>Rp <?= number_format($row['biaya_perbaikan'], 0, ',', '.'); ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditLaporan<?= $row['id_laporan']; ?>">Update</button>
                                <a href="maintenance.php?hapus=<?= $row['id_laporan']; ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus tiket laporan ini?')">Hapus</a>
                            </td>
                        </tr>

                        <!-- Modal Update Laporan -->
                        <div class="modal fade" id="modalEditLaporan<?= $row['id_laporan']; ?>" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <form method="POST">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Update Progress Perbaikan</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_laporan" value="<?= $row['id_laporan']; ?>">
                                            <input type="hidden" name="id_aset" value="<?= $row['id_aset']; ?>">
                                            
                                            <div class="mb-3">
                                                <label class="form-label">Aset</label>
                                                <input type="text" class="form-control" value="<?= htmlspecialchars($row['kode_aset'] . ' - ' . $row['nama_aset']); ?>" disabled>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Teknisi Penanggung Jawab</label>
                                                <select name="id_user" class="form-select" required>
                                                    <?php foreach ($list_user as $u) : ?>
                                                        <option value="<?= $u['id_user']; ?>" <?= ($row['id_user'] == $u['id_user']) ? 'selected' : ''; ?>>
                                                            <?= htmlspecialchars($u['nama']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Deskripsi Kerusakan / Tindakan</label>
                                                <textarea name="deskripsi_kerusakan" class="form-control" rows="3" required><?= htmlspecialchars($row['deskripsi_kerusakan']); ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Status Perbaikan</label>
                                                <select name="status_perbaikan" class="form-select" required>
                                                    <?php
                                                    $status_opsi = ['Pending', 'Proses', 'Selesai'];
                                                    foreach ($status_opsi as $st) {
                                                        $sel = ($row['status_perbaikan'] == $st) ? 'selected' : '';
                                                        echo "<option value='$st' $sel>$st</option>";
                                                    }
                                                    ?>
                                                </select>
                                                <small class="text-muted">Jika dipilih <b>Selesai</b>, status kondisi aset otomatis kembali menjadi <b>Baik</b>.</small>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Biaya Perbaikan (Rp)</label>
                                                <input type="number" name="biaya_perbaikan" class="form-control" value="<?= (int)$row['biaya_perbaikan']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="update_laporan" class="btn btn-primary">Simpan Update</button>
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

    <!-- Modal Tambah Laporan -->
    <div class="modal fade" id="modalTambahLaporan" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <form method="POST">
                    <div class="modal-header">
                        <h5 class="modal-title">Buat Laporan Kerusakan Baru</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Pilih Aset Bermasalah</label>
                            <select name="id_aset" class="form-select" required>
                                <?php foreach ($list_aset as $a) : ?>
                                    <option value="<?= $a['id_aset']; ?>">
                                        <?= htmlspecialchars($a['kode_aset'] . " - " . $a['nama_aset']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tugaskan Teknisi</label>
                            <select name="id_user" class="form-select" required>
                                <?php foreach ($list_user as $u) : ?>
                                    <option value="<?= $u['id_user']; ?>"><?= htmlspecialchars($u['nama']); ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Tanggal Lapor</label>
                            <input type="date" name="tgl_lapor" class="form-control" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Deskripsi Kerusakan</label>
                            <textarea name="deskripsi_kerusakan" class="form-control" rows="3" placeholder="Jelaskan detail kerusakan..." required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Status Awal</label>
                            <select name="status_perbaikan" class="form-select" required>
                                <option value="Pending">Pending</option>
                                <option value="Proses">Proses</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Estimasi Biaya (Rp)</label>
                            <input type="number" name="biaya_perbaikan" class="form-control" value="0" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_laporan" class="btn btn-primary">Kirim Laporan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>