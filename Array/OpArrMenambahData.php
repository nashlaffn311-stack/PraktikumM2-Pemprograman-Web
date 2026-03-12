<?php
function cetak($arr): void {
    for ($x = 0; $x < count($arr); $x++) {
        echo "Nama: $arr[$x] <br>";
    }
}

$nama = array("Andi", "Budi", "Cecep");
cetak($nama);

//Menambah satu data
echo "Setelah ditambah satu nilai <br>";
$nama[] = "Zaim";
cetak($nama);

//Menambah beberapa data sekaligus
echo "Setelah ditambah lebih dari satu nilai <br>";
array_push($nama, "Mega", "Caca");
cetak($nama);
?>