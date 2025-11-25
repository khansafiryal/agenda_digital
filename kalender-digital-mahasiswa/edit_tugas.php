<?php
include 'functions.php';

$tugas = load_data('data/tugas.json');
$index = isset($_GET['index']) ? intval($_GET['index']) : -1;

if(!isset($tugas[$index])){
    header("Location: tugas.php");
    exit;
}

// Proses update
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $tugas[$index]['nama'] = trim($_POST['nama'] ?? '');
    $tugas[$index]['matkul'] = trim($_POST['matkul'] ?? '');
    $tugas[$index]['deadline'] = trim($_POST['deadline'] ?? '');
    save_data('data/tugas.json', $tugas);
    header("Location: tugas.php");
    exit;
}

$data = $tugas[$index];
ob_start();
?>

<div class="container mt-4">
<h3>Edit Tugas: <?= htmlspecialchars($data['nama']) ?> (Index: <?= $index ?>)</h3>
<form method="POST" class="p-4 rounded shadow bg-white">
    <div class="mb-3">
        <label class="form-label"><strong>Nama Tugas:</strong></label>
        <input type="text" name="nama" class="form-control" value="<?= htmlspecialchars($data['nama']) ?>" required>
    </div>

    <div class="mb-3">
        <label class="form-label"><strong>Mata Kuliah:</strong></label>
        <input type="text" name="matkul" class="form-control" value="<?= htmlspecialchars($data['matkul']) ?>" required>
    </div>

    <div class="mb-4">
        <label class="form-label"><strong>Deadline:</strong></label>
        <input type="datetime-local" name="deadline" class="form-control" value="<?= htmlspecialchars($data['deadline']) ?>">
    </div>

    <div class="text-center">
        <button type="submit" class="btn btn-primary px-4">Simpan Perubahan</button>
        <a href="tugas.php" class="btn btn-secondary px-4">Batal</a>
    </div>
</form>
</div>

<?php
$content = ob_get_clean();
$title = "Edit Tugas";
include 'base.php';
