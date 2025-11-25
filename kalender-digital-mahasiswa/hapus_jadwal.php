<?php
include 'functions.php';
$jadwal = load_data('data/jadwal.json');
$index = isset($_GET['index']) ? (int)$_GET['index'] : -1;

if(isset($jadwal[$index])){
    array_splice($jadwal, $index, 1);
    save_data('data/jadwal.json', $jadwal);
}

header("Location: jadwal.php");
exit;
