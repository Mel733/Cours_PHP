<?php
$prenom = 'Mélodie';
$age = 18;
$ville = 'Sucy-en-brie';
$statutEtudiant = true;


echo "Je m'apelle $prenom et j'ai $age ans". PHP_EOL;
echo "J'habite à $ville". PHP_EOL;
$age = $age+5;
echo "Dans 5ans, j'aurais $age ans". PHP_EOL;

if($statutEtudiant == true){
    echo "Est étudiante";
}
