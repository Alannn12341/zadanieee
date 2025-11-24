<?php



        $tab1 = array(7,3,1,6,9,5,4,10,2,2);



function odczyt($t, $n){
    return $t[$n];
}

function zmiana($t, $n, $v){
    $t[$n] = $v;
    return $t;
}

function kopia($t){
    $k = [];
    for($i=0; $i<count($t); $i++){
        $k[$i] = $t[$i];
    }
    return $k;
}

function sumaind($a, $b){
    $s = [];
    for($i=0; $i<count($a); $i++){
        $s[$i] = $a[$i] + $b[$i];
    }
    return $s;
}

function odwroc($t){
    $nowa = [];
    $len = count($t);
    for($i=0; $i<$len; $i++){
        $nowa[$i] = $t[$len - $i - 1];
    }
    return $nowa;
}

function srednia2($t){
    return array_sum($t) / count($t);
}

function maksimum($t){
    return max($t);
}



echo "<h3>Wyniki zadań 1–4</h3>";

echo "5. komórka tab1: " . odczyt($tab1,4) . "<br>";

$tab1 = zmiana($tab1,6,12);

$tab2 = kopia($tab1);

$tab3 = sumaind($tab1,$tab2);

$tab2 = odwroc($tab1);

echo "Średnia tab1: " . srednia2($tab1) . "<br>";
echo "Maksimum tab3: " . maksimum($tab3) . "<br><br><br>";



echo "<h2>ZADANIE Z WYKŁADU</h2>";

$tab1 = [7,3,1,6,9,5,4,10,2,2];

echo "5. komórka tab1: " . $tab1[4] . "<br><br>";

$tab1[6] = 12;

$tab2 = [];
        for($i=0; $i<count($tab1); $i++){
$tab2[$i] = $tab1[$i];
        }

$tab3 = [];
        for($i=0; $i<count($tab1); $i++){
$tab3[$i] = $tab1[$i] + $tab2[$i];
        }

$tab2 = [];
$dl = count($tab1);
for($i=0; $i<$dl; $i++){
$tab2[$i] = $tab1[$dl - $i - 1];
        }

echo "<pre>";
echo "tab1:\n";
print_r($tab1);

echo "\ntab2 (odwrócona):\n";
print_r($tab2);

echo "\ntab3 (sumy):\n";
print_r($tab3);
echo "</pre>";

        ?>
