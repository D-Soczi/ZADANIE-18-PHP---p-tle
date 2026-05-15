<?php

echo "1.<br>";

for($i=1; $i<=10; $i++){
    echo $i . " ";
}

echo "<br><br>2.<br>";

for($i=10; $i>=1; $i--){
    echo $i . " ";
}

echo "<br><br>3.<br>";

$suma = 0;

for($i=1; $i<=10; $i++){
    $suma += $i;
}

echo $suma;

echo "<br><br>4.<br>";

for($i=2; $i<=20; $i+=2){
    echo $i . " ";
}

echo "<br><br>5.<br>";

$x = 12;
$y = 1000;
$kwota = 0;

for($i=1; $i<=$x; $i++){
    $kwota += $y;
    $kwota *= 1.08;
}

echo round($kwota,2);

echo "<br><br>6.<br>";

$a = 5;
$r = 10;
$suma = 0;

for($i=0; $i<100; $i++){
    $suma += $a + ($i * $r);
}

echo $suma;

echo "<br><br>7.<br>";

$suma = 0;

for($i=10; $i>=1; $i--){
    $suma += $i * $i;
}

echo $suma;

echo "<br><br>8.<br>";

$x = 20;
$y = 5;
$z = 2;

$suma = 0;

for($i=0; $i<$y; $i++){

    $suma += $x;
    $x -= $z;

}

echo $suma;

echo "<br><br>9.<br>";

$k = 3;

echo $suma * $k;

echo "<br><br>10.<br>";

$a = 10;
$b = 5;
$znak = "+";

if($znak == "+"){
    echo $a + $b;
}

if($znak == "-"){
    echo $a - $b;
}

if($znak == "*"){
    echo $a * $b;
}

if($znak == "/"){
    echo $a / $b;
}

echo "<br><br>11.<br>";

$n = 10;
$x = 5;
$y = 3;

for($i=0; $i<$n; $i++){
    echo $x + ($i * $y) . " ";
}

echo "<br><br>12.<br>";

$a = 5;
$b = -5;

while($a + $b != 0){

    echo $a + $b;

}

echo "0";

echo "<br><br>13.<br>";

$n = 5;
$silnia = 1;

for($i=1; $i<=$n; $i++){
    $silnia *= $i;
}

echo $silnia;

echo "<br><br>14.<br>";

$liczba = 2;

for($i=1; $i<=5; $i++){

    echo $liczba . " ";

    $liczba = $liczba * $liczba;
}

echo "<br><br>15.<br>";

$suma = 0;

for($i=1; $i<=10; $i++){

    $los = rand(50,100);

    echo $los . " ";

    $suma += $los;
}

echo "<br>";
echo $suma;
echo "<br>";
echo $suma / 10;

?>