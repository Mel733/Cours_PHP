<?php
$temperatures = [12, 15, 9, 18, 21, 17, 14];
$moyenne = array_sum($temperatures)/count($temperatures);

function maximum(array $temperatures): int{
  $max = $temperatures[0];
  foreach($temperatures as $chiffre){
    if($chiffre > $max){
        $max = $chiffre;
    }
  } return $max;
 
  
}

 
  
function compterAuDessus(array $temperatures, float $moyenne): int{
    $jour = 0;
      foreach($temperatures as $jourTemp){
        if($jourTemp > $moyenne)
          $jour +=1;
      }
     return $jour;
}      

$maxi = maximum($temperatures);
$numeroJour = compterAuDessus($temperatures, $moyenne);


echo "Maximum: $maxi". PHP_EOL;
echo "Moyenne :".round($moyenne, 1). PHP_EOL;
echo "Jour au dessus de la moyenne : $numeroJour";