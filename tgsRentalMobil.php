<?php
// tgsRentalMobil.php
    $hari = $_POST['hari'];
    $biayaMobil = 350000;
    $biayaSupir = 150000;
    $biayaAsuransi = 30000;

    // Total biaya
    $total = ($biayaMobil + $biayaSupir) * $hari + $biayaAsuransi;

    echo "berapa hari sewa ".$hari."<br>" ;
    echo "biaya mobil adalah ".$biayaMobil."<br>" ;
    echo "biaya supir adalah ".$biayaSupir."<br>" ;
    echo "biaya asuransi adalah ".$biayaAsuransi;

?>