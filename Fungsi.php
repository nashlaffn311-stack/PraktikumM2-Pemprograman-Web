<h4><?php
function Halo1($nama): void {
    echo "Hello, $nama!";
}
Halo1("World");
?></h4>

<?php
function Halo2($nama = "World"): void {
    echo "Hello, $nama!<br>";
}
Halo2();
Halo2(nama: "Dia");
?>

<h4><?php
function Halo3(int $x = 0, int $y = 0): void {
    echo $x + $y;
}
Halo3(5,4);
?></h4>

<?php
function Halo4(int $x = 0, int $y = 0): int {
    return $x + $y;
}
echo "<br>";
echo Halo4(5,4);

$r = Halo4(2,2);
echo "<br>$r";
?>
