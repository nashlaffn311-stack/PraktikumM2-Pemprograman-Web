<?php
//Percabangan dengan If Statement
    $angka = 10;

    if ($angka > 5) {
        echo "Angka lebih besar dari 5";
    }
?>

<h4><?php
//Percabangan dengan If/Else Statement
    $angka = 10;

    if ($angka > 5) {
        echo "Angka lebih besar dari 5";
    } else {
        echo "Angka tidak lebih bedar dari 5";
    } 
?></h4>

<h3><?php
//Percabangan dengan If/Else If/Else Statement
    $nilai = 75;

    if ($nilai >= 90) {
        echo "Nilai A";
    } elseif ($nilai >= 75) {
        echo "Nilai B";
    } else {
        echo "Nilai c";
    }
?></h3>

<?php
//Percabangan dengan Switch Case
$warna = "merah";

switch ($warna) {
    case "merah":
        echo "Warna adalah merah";
        break;
    case "biru":
        echo "Warna adalah biru";
        break;
    default:
        echo "warna tidak diketahui";
}
?>

<h4><?php
//Percabangan dengan Operator Ternary
$umur = 18;
$status = ($umur >= 18) ? "Dewasa" : "Anak-anak";
echo $status;
?></h4>

<?php
//Percabangan Bersarang (Nested Conditionals)
$username = $GET['user'] ?? "Guest";
echo $username;
?>

