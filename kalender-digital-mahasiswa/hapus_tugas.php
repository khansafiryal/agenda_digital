<?php
include 'functions.php';

$tugas = load_data('data/tugas.json');
$index = isset($_GET['index']) ? intval($_GET['index']) : -1;

if(isset($tugas[$index])){
    array_splice($tugas, $index, 1); // Hapus tugas
    save_data('data/tugas.json', $tugas);
}

header("Location: tugas.php");
exit;
