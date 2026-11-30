<?php

$liste = ["pain", "lait", "oeufs"];

$liste[]= "beurre";

echo "Nombre d'articles: ". count($liste). PHP_EOL;

echo $liste[0]. PHP_EOL;

echo $liste[1]. PHP_EOL;

foreach ($liste as $produit){
    echo "-$produit". PHP_EOL;
}