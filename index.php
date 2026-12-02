<?php
session_start();
if (!isset($_SESSION['id_user'])) {
    header("Location: login.php");
    exit;
}

include 'config/koneksi.php';

$pesan = "";
$tipe_pesan = "";

// 1. CREATE: Proses Tambah Data Aset
if (isset($_POST['simpan_aset'])) {
    $kode_aset  = mysqli_real_escape_string($conn, $_POST['kode_aset']);
    $nama_aset  = mysqli_real_escape_string($conn, $_POST['nama_aset']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $id_lokasi  = (int) $_POST['id_lokasi'];
    $kondisi    = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $tgl_pasang = mysqli_real_escape_string($conn, $_POST['tgl_pasang']);

    $query = "INSERT INTO aset_infrastruktur (kode_aset, nama_aset, kategori, id_lokasi, kondisi, tgl_pasang) 
              VALUES ('$kode_aset', '$nama_aset', '$kategori', '$id_lokasi', '$kondisi', '$tgl_pasang')";
    
   try {
    mysqli_query($conn, $query);
    $pesan = "Data aset berhasil ditambahkan!";
    $tipe_pesan = "success";
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() == 1062) {
        $pesan = "Gagal: Kode aset <strong>$kode_aset</strong> sudah terdaftar!";
        $tipe_pesan = "danger";
    } else {
        $pesan = "Gagal menambah data: " . $e->getMessage();
        $tipe_pesan = "danger";
    }
}
}

// 2. UPDATE: Proses Ubah Data Aset
if (isset($_POST['update_aset'])) {
    $id_aset    = (int) $_POST['id_aset'];
    $kode_aset  = mysqli_real_escape_string($conn, $_POST['kode_aset']);
    $nama_aset  = mysqli_real_escape_string($conn, $_POST['nama_aset']);
    $kategori   = mysqli_real_escape_string($conn, $_POST['kategori']);
    $id_lokasi  = (int) $_POST['id_lokasi'];
    $kondisi    = mysqli_real_escape_string($conn, $_POST['kondisi']);
    $tgl_pasang = mysqli_real_escape_string($conn, $_POST['tgl_pasang']);

    $query = "UPDATE aset_infrastruktur SET 
              kode_aset='$kode_aset', nama_aset='$nama_aset', kategori='$kategori', 
              id_lokasi='$id_lokasi', kondisi='$kondisi', tgl_pasang='$tgl_pasang' 
              WHERE id_aset=$id_aset";

    if (mysqli_query($conn, $query)) {
        $pesan = "Data aset berhasil diperbarui!";
        $tipe_pesan = "success";
    } else {
        $pesan = "Gagal memperbarui data: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// 3. DELETE: Proses Hapus Data Aset
if (isset($_GET['hapus'])) {
    $id_hapus = (int) $_GET['hapus'];
    $query = "DELETE FROM aset_infrastruktur WHERE id_aset=$id_hapus";

    if (mysqli_query($conn, $query)) {
        $pesan = "Data aset berhasil dihapus!";
        $tipe_pesan = "warning";
    } else {
        $pesan = "Gagal menghapus data: " . mysqli_error($conn);
        $tipe_pesan = "danger";
    }
}

// Ambil data lokasi untuk dropdown form
$list_lokasi = mysqli_query($conn, "SELECT * FROM lokasi ORDER BY nama_gedung ASC");
$data_lokasi = [];
while ($row = mysqli_fetch_assoc($list_lokasi)) {
    $data_lokasi[] = $row;
}

// 4. READ: Ambil seluruh data aset beserta nama gedungnya (JOIN)
$query_aset = "SELECT aset_infrastruktur.*, lokasi.nama_gedung, lokasi.lantai 
               FROM aset_infrastruktur 
               JOIN lokasi ON aset_infrastruktur.id_lokasi = lokasi.id_lokasi 
               ORDER BY aset_infrastruktur.id_aset DESC";
$hasil_aset = mysqli_query($conn, $query_aset);

// Hitung statistik ringkas & susun info running text otomatis
$total_aset = mysqli_num_rows($hasil_aset);
$aset_baik  = mysqli_num_rows(mysqli_query($conn, "SELECT id_aset FROM aset_infrastruktur WHERE kondisi='Baik'"));
$q_rusak    = mysqli_query($conn, "SELECT ai.kode_aset, ai.nama_aset, ai.kondisi, l.nama_gedung 
                                   FROM aset_infrastruktur ai 
                                   JOIN lokasi l ON ai.id_lokasi = l.id_lokasi 
                                   WHERE ai.kondisi != 'Baik'");
$aset_rusak = mysqli_num_rows($q_rusak);

$info_ticker = [];
while ($r = mysqli_fetch_assoc($q_rusak)) {
    $info_ticker[] = "⚠️ [{$r['kode_aset']}] {$r['nama_aset']} ({$r['nama_gedung']}) berstatus {$r['kondisi']}";
}
$teks_berjalan = !empty($info_ticker) 
    ? implode(" &nbsp;&nbsp;•&nbsp;&nbsp; ", $info_ticker) . " &nbsp;&nbsp;•&nbsp;&nbsp; Segera tindak lanjuti pada menu Laporan Maintenance!"
    : "✅ Seluruh fasilitas dan aset infrastruktur dalam kondisi Prima / Baik. Tetap lakukan pengecekan berkala!";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard | SIM-INFRA Kelompok 2</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <?php include 'includes/navbar.php'; ?>

    <div class="container my-4">
        
        <?php if ($pesan != "") : ?>
            <div class="alert alert-<?= $tipe_pesan; ?> alert-dismissible fade show rounded-4 shadow-sm" role="alert">
                <i class="bi bi-info-circle-fill me-2"></i><?= $pesan; ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <!-- Running Text Informasi Penting -->
        <div class="ticker-wrapper mb-4">
            <span class="ticker-badge">
                <i class="bi bi-megaphone-fill"></i> INFO SARPRAS
            </span>
            <div class="ticker-content">
                <div class="ticker-scroll">
                    <?= $teks_berjalan; ?>
                </div>
            </div>
        </div>

        <!-- Hero Welcome Banner -->
        <div class="hero-banner mb-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3">
            <div>
                <span class="badge bg-white text-primary fw-semibold mb-2 px-3 py-1 rounded-pill">
                    <i class="bi bi-activity me-1"></i> Monitoring Real-Time
                </span>
                <h4 class="fw-bold mb-1">Dashboard Infrastruktur & Sarpras</h4>
                <p class="mb-0 text-white-50 small">Klik kartu statistik di bawah untuk memfilter daftar aset berdasarkan kondisinya secara instan.</p>
            </div>
            <div>
                <button class="btn btn-light text-primary fw-bold px-4 py-2 rounded-pill shadow-sm" data-bs-toggle="modal" data-bs-target="#modalTambah">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Aset Baru
                </button>
            </div>
        </div>

        <!-- KPI Stat Cards (Bisa Diklik untuk Filter) -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="stat-card active-filter d-flex align-items-center justify-content-between" id="card-semua" onclick="filterAset('semua', this)">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">TOTAL ASET TERDAFTAR</span>
                        <h3 class="fw-extrabold mb-0"><?= $total_aset; ?> <small class="fs-6 fw-normal text-muted">Unit</small></h3>
                        <small class="text-primary fw-medium" style="font-size: 0.72rem;"><i class="bi bi-funnel"></i> Tampilkan semua</small>
                    </div>
                    <div class="stat-icon icon-blue">
                        <i class="bi bi-hdd-stack-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center justify-content-between" id="card-baik" onclick="filterAset('baik', this)">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">KONDISI PRIMA / BAIK</span>
                        <h3 class="fw-extrabold text-success mb-0"><?= $aset_baik; ?> <small class="fs-6 fw-normal text-muted">Unit</small></h3>
                        <small class="text-success fw-medium" style="font-size: 0.72rem;"><i class="bi bi-funnel"></i> Klik lihat daftar</small>
                    </div>
                    <div class="stat-icon icon-green">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="stat-card d-flex align-items-center justify-content-between" id="card-rusak" onclick="filterAset('rusak', this)">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">PERLU PERBAIKAN</span>
                        <h3 class="fw-extrabold text-danger mb-0"><?= $aset_rusak; ?> <small class="fs-6 fw-normal text-muted">Unit</small></h3>
                        <small class="text-danger fw-medium" style="font-size: 0.72rem;"><i class="bi bi-funnel"></i> Klik lihat daftar</small>
                    </div>
                    <div class="stat-icon icon-red">
                        <i class="bi bi-exclamation-triangle-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tabel Data Aset -->
        <div class="table-card" id="tabel-aset-section">
            <div class="p-4 bg-white border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h5 class="mb-0 fw-bold">
                        Inventaris Aset Infrastruktur 
                        <span id="label-filter" class="badge bg-primary-subtle text-primary fs-6 ms-2 rounded-pill">Semua Unit</span>
                    </h5>
                    <small class="text-muted">Daftar seluruh perangkat dan fasilitas yang tercatat di sistem</small>
                </div>
                <button type="button" id="btn-reset-filter" class="btn btn-sm btn-outline-secondary rounded-pill d-none" onclick="filterAset('semua', document.getElementById('card-semua'))">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset Filter
                </button>
            </div>
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kode Aset</th>
                            <th>Nama Aset</th>
                            <th>Kategori</th>
                            <th>Lokasi Penempatan</th>
                            <th>Kondisi</th>
                            <th>Tgl Pasang</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($hasil_aset)) : 
                            $badge = "badge-soft-success";
                            $icon_kon = "bi-check-circle-fill";
                            $status_filter = "baik";

                            if ($row['kondisi'] == 'Rusak Ringan') {
                                $badge = "badge-soft-warning";
                                $icon_kon = "bi-exclamation-circle-fill";
                                $status_filter = "rusak";
                            }
                            if ($row['kondisi'] == 'Rusak Berat') {
                                $badge = "badge-soft-danger";
                                $icon_kon = "bi-x-octagon-fill";
                                $status_filter = "rusak";
                            }
                        ?>
                        <tr class="baris-aset" data-status="<?= $status_filter; ?>">
                            <td class="text-muted fw-semibold"><?= $no++; ?></td>
                            <td><span class="badge bg-light text-dark border fw-semibold px-2 py-1"><?= htmlspecialchars($row['kode_aset']); ?></span></td>
                            <td class="fw-semibold text-dark"><?= htmlspecialchars($row['nama_aset']); ?></td>
                            <td><span class="text-secondary"><i class="bi bi-tag me-1"></i><?= htmlspecialchars($row['kategori']); ?></span></td>
                            <td>
                                <div class="fw-medium"><?= htmlspecialchars($row['nama_gedung']); ?></div>
                                <small class="text-muted"><?= htmlspecialchars($row['lantai']); ?></small>
                            </td>
                            <td>
                                <span class="<?= $badge; ?>">
                                    <i class="bi <?= $icon_kon; ?> me-1"></i><?= $row['kondisi']; ?>
                                </span>
                            </td>
                            <td class="text-muted"><?= date('d M Y', strtotime($row['tgl_pasang'])); ?></td>
                            <td class="text-center">
                                <button class="btn btn-sm btn-outline-primary rounded-3 me-1" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $row['id_aset']; ?>" title="Edit">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <a href="index.php?hapus=<?= $row['id_aset']; ?>" class="btn btn-sm btn-outline-danger rounded-3" onclick="return confirm('Yakin ingin menghapus aset <?= htmlspecialchars($row['nama_aset']); ?>?')" title="Hapus">
                                    <i class="bi bi-trash3"></i>
                                </a>
                            </td>
                        </tr>

                        <!-- Modal Edit -->
                        <div class="modal fade" id="modalEdit<?= $row['id_aset']; ?>" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow rounded-4">
                                    <form method="POST" action="">
                                        <div class="modal-header border-bottom-0 pb-0">
                                            <h5 class="modal-title fw-bold">Edit Data Aset</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <input type="hidden" name="id_aset" value="<?= $row['id_aset']; ?>">
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Kode Aset</label>
                                                <input type="text" name="kode_aset" class="form-control rounded-3" value="<?= htmlspecialchars($row['kode_aset']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Nama Aset</label>
                                                <input type="text" name="nama_aset" class="form-control rounded-3" value="<?= htmlspecialchars($row['nama_aset']); ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Kategori</label>
                                                <select name="kategori" class="form-select rounded-3" required>
                                                    <?php
                                                    $kategori_opsi = ['Kelistrikan', 'Jaringan', 'Pendingin/AC', 'Multimedia', 'Bangunan'];
                                                    foreach ($kategori_opsi as $kat) {
                                                        $sel = ($row['kategori'] == $kat) ? 'selected' : '';
                                                        echo "<option value='$kat' $sel>$kat</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Lokasi Penempatan</label>
                                                <select name="id_lokasi" class="form-select rounded-3" required>
                                                    <?php foreach ($data_lokasi as $lok) : ?>
                                                        <option value="<?= $lok['id_lokasi']; ?>" <?= ($row['id_lokasi'] == $lok['id_lokasi']) ? 'selected' : ''; ?>>
                                                            <?= htmlspecialchars($lok['nama_gedung'] . " - " . $lok['lantai']); ?>
                                                        </option>
                                                    <?php endforeach; ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Kondisi</label>
                                                <select name="kondisi" class="form-select rounded-3" required>
                                                    <?php
                                                    $kondisi_opsi = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
                                                    foreach ($kondisi_opsi as $kon) {
                                                        $sel = ($row['kondisi'] == $kon) ? 'selected' : '';
                                                        echo "<option value='$kon' $sel>$kon</option>";
                                                    }
                                                    ?>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label small fw-semibold">Tanggal Pasang</label>
                                                <input type="date" name="tgl_pasang" class="form-control rounded-3" value="<?= $row['tgl_pasang']; ?>" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-top-0 pt-0">
                                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" name="update_aset" class="btn btn-primary rounded-3 px-4">Simpan Perubahan</button>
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

    <!-- Modal Tambah -->
    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow rounded-4">
                <form method="POST" action="">
                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">Tambah Aset Infrastruktur</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kode Aset</label>
                            <input type="text" name="kode_aset" class="form-control rounded-3" placeholder="Contoh: INF-AC-007" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Aset</label>
                            <input type="text" name="nama_aset" class="form-control rounded-3" placeholder="Contoh: AC Panasonic 1.5 PK" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kategori</label>
                            <select name="kategori" class="form-select rounded-3" required>
                                <option value="Kelistrikan">Kelistrikan</option>
                                <option value="Jaringan">Jaringan</option>
                                <option value="Pendingin/AC">Pendingin/AC</option>
                                <option value="Multimedia">Multimedia</option>
                                <option value="Bangunan">Bangunan</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Lokasi Penempatan</label>
                            <select name="id_lokasi" class="form-select rounded-3" required>
                                <?php foreach ($data_lokasi as $lok) : ?>
                                    <option value="<?= $lok['id_lokasi']; ?>">
                                        <?= htmlspecialchars($lok['nama_gedung'] . " - " . $lok['lantai']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Kondisi Awal</label>
                            <select name="kondisi" class="form-select rounded-3" required>
                                <option value="Baik">Baik</option>
                                <option value="Rusak Ringan">Rusak Ringan</option>
                                <option value="Rusak Berat">Rusak Berat</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Tanggal Pasang</label>
                            <input type="date" name="tgl_pasang" class="form-control rounded-3" value="<?= date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="modal-footer border-top-0 pt-0">
                        <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" name="simpan_aset" class="btn btn-primary rounded-3 px-4">Simpan Data</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function filterAset(kategori, elemenKartu) {
            // Reset highlight semua kartu
            document.querySelectorAll('.stat-card').forEach(card => card.classList.remove('active-filter'));
            if (elemenKartu) elemenKartu.classList.add('active-filter');

            // Filter baris tabel
            const baris = document.querySelectorAll('.baris-aset');
            baris.forEach(tr => {
                if (kategori === 'semua' || tr.getAttribute('data-status') === kategori) {
                    tr.style.display = '';
                } else {
                    tr.style.display = 'none';
                }
            });

            // Ubah label judul & tombol reset
            const label = document.getElementById('label-filter');
            const btnReset = document.getElementById('btn-reset-filter');

            if (kategori === 'semua') {
                label.textContent = 'Semua Unit';
                label.className = 'badge bg-primary-subtle text-primary fs-6 ms-2 rounded-pill';
                btnReset.classList.add('d-none');
            } else if (kategori === 'baik') {
                label.textContent = 'Kondisi Prima / Baik';
                label.className = 'badge bg-success-subtle text-success fs-6 ms-2 rounded-pill';
                btnReset.classList.remove('d-none');
            } else if (kategori === 'rusak') {
                label.textContent = 'Perlu Perbaikan (Rusak)';
                label.className = 'badge bg-danger-subtle text-danger fs-6 ms-2 rounded-pill';
                btnReset.classList.remove('d-none');
            }

            // Scroll halus ke arah tabel saat kartu diklik
            document.getElementById('tabel-aset-section').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
        }
    </script>
</body>
</html>