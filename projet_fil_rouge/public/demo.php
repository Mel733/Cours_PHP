<?php
declare(strict_types=1);
require_once __DIR__ . '/pret.php';
require_once __DIR__ . '/emprunteur.php';
require_once __DIR__ . '/equipement.php';



$emprunteur = new Emprunteur("Léa", "lea@gmail.com");
$equipement = new Equipement("PC-01", "Ordinateur portable");
$dateDebut = new DateTimeImmutable("2026-11-30");
$retourPrevu = $dateDebut->modify("+".$equipement->dureeMaxJours()."days");


 
$pret1 = new Pret($equipement, $emprunteur, $retourPrevu, $dateDebut);
$dateRetard = new DateTimeImmutable("2026-12-16");


if($pret1->estEnRetard($dateRetard)){
    echo "Léa est en retard".PHP_EOL;
} else{
    echo "Léa n'est pas en retard".PHP_EOL;
}

echo $equipement->decrire().PHP_EOL;
$pret1->cloturer();
echo $equipement->decrire().PHP_EOL;


try{
    $emprunteur2 = new Emprunteur("Tom", "tom@gmail.com");
    $pret2 = new Pret($equipement, $emprunteur2, $retourPrevu, $dateDebut);
} catch(LogicException $erreur){
   echo $erreur->getMessage().PHP_EOL;

}

echo $equipement->decrire().PHP_EOL;