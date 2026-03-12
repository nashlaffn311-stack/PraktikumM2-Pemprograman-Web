<?php

$n = $_GET['n'];

function prima($x){
    if($x < 2) return false;
    for($i=2;$i<=sqrt($x);$i++){
        if($x % $i == 0) return false;
    }
    return true;
}

function faktor($x){
    $count = 0;
    for($i=1;$i<=sqrt($x);$i++){
        if($x % $i == 0){
            if($i == $x/$i)
                $count += 1;
            else
                $count += 2;
        }
    }
    return $count;
}

$max = 0;
$jawab = 0;

for($p=2;$p<=$n;$p++){

    if(prima($p) && $n % $p == 0){

        $telur = $n * $p;

        $f = faktor($telur);

        if($f > $max){
            $max = $f;
            $jawab = $p;
        }
    }
}

echo $jawab;

?>