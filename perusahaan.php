<?php
$perhari = 125000;
$perjam= 8    ;     
$harian = 7  ;    
$lembur_perjam = 35000;
$jumlah_lembur = 2     ;   ; 
$waktu_lembur = 3   ;

$upah_harian = $perhari * $perjam;
$upah_normal_mingguan = $upah_harian * $harian;

$total_lembur_mingguan = $jumlah_lembur * $waktu_lembur * $lembur_perjam;

$total_mingguan = $upah_normal_mingguan + $total_lembur_mingguan;

$total_bulanan = $total_mingguan * 4;

echo "upah harian = ". $upah_harian ."<br>";
echo "upah normal minngguan = ". $upah_normal_mingguan."<br>";
echo "total lembur mingguan = ". $total_lembur_mingguan."<br>";
echo "total mingguan = ". $total_mingguan."<br>";
echo "total bulanan = ". $total_bulanan;

?>