<?php
require_once 'functions.php';

// Load semua tugas
$tugas = load_data('data/tugas.json');

// Pisahkan tugas selesai & belum
$tugas_selesai = array_filter($tugas, function($t) {
    return isset($t['status']) && $t['status'] === true;
});

?>

<?php include 'base.php'; ?>

<?php startblock('content'); ?>
<div class="container mt-4">
    <h3 class="mt-4 text-success">Tugas Selesai (<?php echo count($tugas_selesai); ?>)</h3>
    <?php if (!empty($tugas_selesai)) { ?>
    <table class="table table-bordered table-striped table-sm mt-2">
        <thead class="table-success">
            <tr>
                <th>No.</th>
                <th>Nama Tugas</th>
                <th>Mata Kuliah</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
        <?php $i = 1; foreach($tugas_selesai as $t) { ?>
            <tr>
                <td><?php echo $i++; ?></td>
                <td><?php echo htmlspecialchars($t['nama']); ?></td>
                <td><?php echo htmlspecialchars($t['matkul']); ?></td>
                <td><?php echo datetimeformat($t['deadline']); ?></td>
            </tr>
        <?php } ?>
        </tbody>
    </table>
    <?php } else { ?>
        <p>🎉 Tidak ada tugas yang selesai!</p>
    <?php } ?>
</div>
<?php endblock(); ?>
