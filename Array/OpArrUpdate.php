<?php
function cetak($arr): void {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] <br>";
    }
}

$nama = array("Andi", "Budi", "Cecep");
cetak($nama);

//Mengupdate data dengan index
echo "Setelah diupdate <br>";
$nama[2] = "Zaim";
cetak($nama);
?>