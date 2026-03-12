<h4><?php
//Perulangan for
for ($i = 1; $i <= 5; $i++){
    echo "Ini Perulangan for: $i <br>";
}
?></h4>

<?php
//Perulangan while
$i = 1;
while ($i <= 5) {
    echo "Ini Perulangan: $i <br>";
    $i++;
}
?>

<h4><?php
//Perulangan do/while
$i = 1;
do {
    echo "Ini Perulangan: $i <br>";
    $i++;
} while ($i <= 5);
?></h4>

<?php
$angka = [1, 2, 3, 4, 5];
foreach ($angka as $num) {
    echo "Ini perulangan foreach: $num <br>";
}
?>