<?php
include 'functions.php';
$jadwal = load_data('data/jadwal.json');

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $new = [
        "matkul" => trim($_POST['matkul'] ?? ''),
        "hari" => strtolower(trim($_POST['hari'] ?? '')),
        "jam" => trim($_POST['jam'] ?? ''),
        "ruangan" => trim($_POST['ruangan'] ?? ''),
        "dosen" => trim($_POST['dosen'] ?? ''),
        "sks" => trim($_POST['sks'] ?? '0')
    ];
    $jadwal[] = $new;
    save_data('data/jadwal.json', $jadwal);
    header("Location: jadwal.php");
    exit;
}

$total_sks = hitung_total_sks($jadwal);

ob_start();
?>
<h3 class="mb-4">Tambah Jadwal Baru</h3>
<div class="p-4 rounded shadow bg-light mb-4">
<form method="post">
<div class="row mb-3 g-3">
    <div class="col-md-4">
        <label class="form-label"><strong>Mata Kuliah:</strong></label>
        <input type="text" name="matkul" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Dosen:</strong></label>
        <input type="text" name="dosen" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>SKS:</strong></label>
        <input type="number" name="sks" class="form-control form-control-sm" required>
    </div>
</div>

<div class="row mb-3 g-3">
    <div class="col-md-4">
        <label class="form-label"><strong>Hari:</strong></label>
        <input type="text" name="hari" placeholder="Senin" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Jam:</strong></label>
        <input type="text" name="jam" placeholder="08:00-09:40" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Ruangan:</strong></label>
        <input type="text" name="ruangan" class="form-control form-control-sm" required>
    </div>
</div>
<button type="submit" class="btn btn-success btn-sm mt-2">Simpan Jadwal</button>
</form>
</div>

<h3 id="judul-jadwal" class="mt-0 mb-0">Daftar Jadwal</h3>
<table class="table table-bordered table-striped table-sm table-auto mt-0">
<thead class="table-primary">
<tr><th>Mata Kuliah</th><th>Hari</th><th>Jam</th><th>Ruangan</th><th>Dosen</th><th>SKS</th><th></th></tr>
</thead>
<tbody>
<?php foreach($jadwal as $i => $j): ?>
<tr>
<td><?= htmlspecialchars($j['matkul']) ?></td>
<td><?= htmlspecialchars($j['hari']) ?></td>
<td><?= htmlspecialchars($j['jam']) ?></td>
<td><?= htmlspecialchars($j['ruangan']) ?></td>
<td><?= htmlspecialchars($j['dosen']) ?></td>
<td><?= htmlspecialchars($j['sks']) ?></td>
<td>
    <a href="edit_jadwal.php?index=<?= $i ?>" class="btn btn-warning btn-sm">Edit</a>
    <a href="hapus_jadwal.php?index=<?= $i ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin hapus jadwal ini?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<p><b>Total SKS Semester:</b> <?= $total_sks ?> SKS</p>

<?php
$scripts = '<style>#judul-jadwal{margin-top:0!important;margin-bottom:0!important;padding-top:0;padding-bottom:0;}</style>';
$content = ob_get_clean();
$title = "Jadwal Kuliah";
include 'base.php';
