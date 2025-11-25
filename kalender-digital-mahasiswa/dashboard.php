<?php
include 'functions.php';
$jadwal = load_data('data/jadwal.json');
$tugas = load_data('data/tugas.json');

$hari_ini = (new DateTime())->format('l');
$jadwal_hari_ini = array_filter($jadwal, fn($j) => strtolower($j['hari'] ?? '') == strtolower($hari_ini));
$tugas_belum = array_filter($tugas, fn($t) => !($t['status'] ?? false));
$tugas_segera = tugas_mendekati_deadline($tugas);
$total_sks = hitung_total_sks($jadwal);
$total_tugas_belum = count($tugas_belum);

ob_start();
?>
<h3>Jadwal Hari Ini</h3>
<?php if($jadwal_hari_ini): ?>
<table class="table table-bordered table-striped mt-2">
<thead class="table-primary">
<tr><th>Mata Kuliah</th><th>Jam</th><th>Ruangan</th><th>Dosen</th><th>SKS</th></tr>
</thead>
<tbody>
<?php foreach($jadwal_hari_ini as $j): ?>
<tr>
<td><?= htmlspecialchars($j['matkul']) ?></td>
<td><?= htmlspecialchars($j['jam']) ?></td>
<td><?= htmlspecialchars($j['ruangan']) ?></td>
<td><?= htmlspecialchars($j['dosen']) ?></td>
<td><?= htmlspecialchars($j['sks']) ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<p><b>Total SKS Hari Ini:</b> <?= hitung_total_sks($jadwal_hari_ini) ?> SKS</p>
<?php else: ?>
<p>Tidak ada jadwal kuliah hari ini.</p>
<?php endif; ?>

<?php if($tugas_segera): ?>
<div class="alert alert-danger mt-4">
<h5>⚠️ PERINGATAN DEADLINE TUGAS!</h5>
<ul>
<?php foreach($tugas_segera as $t): ?>
<li><strong><?= htmlspecialchars($t['nama']) ?></strong> (<?= htmlspecialchars($t['matkul']) ?>) - 
<?= datetimeformat($t['deadline'] ?? '') ?></li>
<?php endforeach; ?>
</ul>
</div>
<?php endif; ?>

<h3 class="mt-4">Tugas Belum Selesai</h3>
<?php if($tugas_belum): ?>
<table class="table table-bordered table-striped mt-2">
<thead class="table-primary"><tr><th>Nama</th><th>Mata Kuliah</th><th>Deadline</th></tr></thead>
<tbody>
<?php foreach($tugas_belum as $t): ?>
<tr>
<td><?= htmlspecialchars($t['nama']) ?></td>
<td><?= htmlspecialchars($t['matkul']) ?></td>
<td><?= datetimeformat($t['deadline'] ?? '') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
</table>
<p><b>Total Tugas Belum Selesai:</b> <?= $total_tugas_belum ?></p>
<?php else: ?>
<p>Tidak ada tugas yang belum selesai.</p>
<?php endif; ?>

<?php
$content = ob_get_clean();
$title = "Dashboard";
include 'base.php';
