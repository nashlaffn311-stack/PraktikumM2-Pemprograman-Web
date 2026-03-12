<!DOCTYPE html>
<html>
<head>
    <title>Konverter Desimal ke Hexadecimal</title>
</head>
<body>

<h2>Konverter Desimal ke Hexadecimal</h2>

<form method="post">
    Masukkan Bilangan Desimal :
    <input type="number" name="desimal">
    <input type="submit" name="konversi" value="Konversi">
</form>

<?php
if(isset($_POST['konversi'])){
    $desimal = $_POST['desimal'];
    $hex = dechex($desimal);

    echo "Bilangan Desimal : ".$desimal."<br>";
    echo "Hasil Hexadecimal : ".$hex;
}
?>

</body>
</html>