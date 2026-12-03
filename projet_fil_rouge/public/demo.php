<?php
declare(strict_types=1);
require_once __DIR__ . '/pret.php'; //appelle les trois fichiers
require_once __DIR__ . '/emprunteur.php';
require_once __DIR__ . '/equipement.php';
require_once __DIR__ . '/registrePret.php';
require_once __DIR__ . '/salle.php';



$catalogue = [new Ordinateur("PC1", "Laptop", "Window"), new VideoProjecteur("VP-3", "Video projetcteur", "beaucoup de lumiere"), new Micro("Micro-5", "Micro", true),
new Salle("Amphi", 100, true, true), new Salle("2.1", 21, false, false), new Salle("1.1", 56, true, false)];
usort($catalogue, fn($a, $b) =>$b->dureeMaxJours()<=>  $a->dureeMaxJours() );

foreach($catalogue as $produit){
   echo $produit->decrire().PHP_EOL;
}
$pc = new Ordinateur("PC1", "Laptop", "Window");
$vp = new VideoProjecteur("VP-3", "Video projetcteur", "beaucoup de lumiere");
$micro = new Micro("Micro-5", "Micro", true);

$registre = new RegistrePrets();
$emprunteur1 = new Emprunteur("Lea", "lea@gmail.com");
$emprunteur2 = new Emprunteur("Tom","tom@gmail.com" );
$datedebut = new DateTimeImmutable("2026-12-01");
$dateControle = new DateTimeImmutable("2026-12-16");

$pret1 = $registre->preter($pc, $emprunteur1,$datedebut);
$pret2 = $registre->preter($vp, $emprunteur1,$datedebut);
$pret3 = $registre->preter($micro, $emprunteur2,$datedebut);

$pret2->cloturer();



echo "Léa - PC-01 : ".$pret1->statut($dateControle)->value.PHP_EOL;
echo "Léa - VP-3 : ".$pret2->statut($dateControle)->value.PHP_EOL;
echo "Tom - Micro-5 : ".$pret3->statut($dateControle)->value.PHP_EOL;