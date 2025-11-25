<?php
include 'functions.php';
$tugas = load_data('data/tugas.json');

// Tambah tugas baru
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $new = [
        "nama" => trim($_POST['nama'] ?? ''),
        "matkul" => trim($_POST['matkul'] ?? ''),
        "deadline" => trim($_POST['deadline'] ?? ''),
        "status" => false
    ];
    $tugas[] = $new;
    usort($tugas, function($a,$b){
        return strtotime($a['deadline'] ?? 0) - strtotime($b['deadline'] ?? 0);
    });
    save_data('data/tugas.json', $tugas);
    header("Location: tugas.php");
    exit;
}

// Pisah tugas belum & selesai
$tugas_belum = [];
$tugas_selesai = [];
foreach($tugas as $t){
    if(!($t['status'] ?? false)) $tugas_belum[] = $t;
    else $tugas_selesai[] = $t;
}

ob_start();
?>
<div class="container mt-4">
<h3 class="mb-4">Tambah Tugas Baru</h3>
<div class="p-4 rounded shadow bg-light mb-4">
<form method="post">
<div class="row mb-3 g-3">
    <div class="col-md-4">
        <label class="form-label"><strong>Nama Tugas:</strong></label>
        <input type="text" name="nama" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Mata Kuliah:</strong></label>
        <input type="text" name="matkul" class="form-control form-control-sm" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Deadline:</strong></label>
        <input type="datetime-local" name="deadline" class="form-control form-control-sm" required>
    </div>
</div>
<button type="submit" class="btn btn-success btn-sm mt-2">Simpan Tugas</button>
</form>
</div>

<hr>

<h3 class="mt-4 text-danger">Tugas Belum Selesai (<?= count($tugas_belum) ?>)</h3>
<?php if($tugas_belum): ?>
<table class="table table-bordered table-striped table-sm mt-2">
<thead class="table-danger">
<tr><th>No.</th><th>Nama Tugas</th><th>Mata Kuliah</th><th>Deadline</th><th></th></tr>
</thead>
<tbody>
<?php foreach($tugas_belum as $i => $t): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= htmlspecialchars($t['nama']) ?></td>
<td><?= htmlspecialchars($t['matkul']) ?></td>
<td><?= datetimeformat($t['deadline'] ?? '') ?></td>
<td>
    <a href="tugas_selesai.php?index=<?= $i ?>" class="btn btn-sm btn-success">Selesai</a>
    <a href="edit_tugas.php?index=<?= $i ?>" class="btn btn-sm btn-warning">Edit</a>
    <a href="hapus_tugas.php?index=<?= $i ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus tugas ini?')">Hapus</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php else: ?>
<p> Tidak ada tugas yang tertunda!</p>
<?php endif; ?>

<hr class="mt-5">

<h3 class="mt-4 text-success">Tugas Selesai (<?= count($tugas_selesai) ?>)</h3>
<?php if($tugas_selesai): ?>
<table class="table table-bordered table-striped table-sm mt-2">
<thead class="table-success">
<tr><th>No.</th><th>Nama Tugas</th><th>Mata Kuliah</th><th>Deadline</th><th></th></tr>
</thead>
<tbody>
<?php foreach($tugas_selesai as $i => $t): ?>
<tr>
<td><?= $i+1 ?></td>
<td><?= htmlspecialchars($t['nama']) ?></td>
<td><?= htmlspecialchars($t['matkul']) ?></td>
<td><?= datetimeformat($t['deadline'] ?? '') ?></td>
<td></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<?php endif; ?>
</div>
<?php
$content = ob_get_clean();
$title = "Daftar Tugas";
include 'base.php';
