<?php
include 'functions.php';
$jadwal = load_data('data/jadwal.json');
$index = isset($_GET['index']) ? (int)$_GET['index'] : -1;

if(!isset($jadwal[$index])){
    header("Location: jadwal.php");
    exit;
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $jadwal[$index] = [
        "matkul" => trim($_POST['matkul'] ?? ''),
        "hari" => strtolower(trim($_POST['hari'] ?? '')),
        "jam" => trim($_POST['jam'] ?? ''),
        "ruangan" => trim($_POST['ruangan'] ?? ''),
        "dosen" => trim($_POST['dosen'] ?? ''),
        "sks" => trim($_POST['sks'] ?? '0')
    ];
    save_data('data/jadwal.json', $jadwal);
    header("Location: jadwal.php");
    exit;
}

$data = $jadwal[$index];

ob_start();
?>
<div class="container mt-4">
<h3 class="mb-4">Edit Jadwal: <?= htmlspecialchars($data['matkul']) ?> (Index: <?= $index ?>)</h3>
<div class="p-4 rounded shadow bg-white mb-4">
<form method="post">
<div class="row mb-3 g-3">
    <div class="col-md-4">
        <label class="form-label"><strong>Mata Kuliah:</strong></label>
        <input type="text" name="matkul" class="form-control form-control-sm" value="<?= htmlspecialchars($data['matkul']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Dosen:</strong></label>
        <input type="text" name="dosen" class="form-control form-control-sm" value="<?= htmlspecialchars($data['dosen']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>SKS:</strong></label>
        <input type="number" name="sks" class="form-control form-control-sm" value="<?= htmlspecialchars($data['sks']) ?>" required>
    </div>
</div>

<div class="row mb-3 g-3">
    <div class="col-md-4">
        <label class="form-label"><strong>Hari:</strong></label>
        <input type="text" name="hari" placeholder="Senin, Selasa..." class="form-control form-control-sm" value="<?= htmlspecialchars($data['hari']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Jam:</strong></label>
        <input type="text" name="jam" placeholder="08:00-09:40" class="form-control form-control-sm" value="<?= htmlspecialchars($data['jam']) ?>" required>
    </div>
    <div class="col-md-4">
        <label class="form-label"><strong>Ruangan:</strong></label>
        <input type="text" name="ruangan" class="form-control form-control-sm" value="<?= htmlspecialchars($data['ruangan']) ?>" required>
    </div>
</div>

<button type="submit" class="btn btn-success btn-sm mt-2">Simpan Perubahan</button>
<a href="jadwal.php" class="btn btn-secondary btn-sm mt-2">Batal</a>
</form>
</div>
</div>
<?php
$content = ob_get_clean();
$title = "Edit Jadwal";
include 'base.php';
