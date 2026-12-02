<?php
declare(strict_types=1);

class Equipement { 
    public function __construct(
        public readonly string $reference) {} 


           public function dureeMaxJours(): int{
        return 14;
    }
        }
class Emprunteur { 
    public function __construct(
        public readonly string $nom) {} 
        }

class Pret
{ 
      public function __construct(
    public Equipement $equipement,
    public Emprunteur $emprunteur,
    public DateTimeImmutable $retourPrevu,
    public DateTimeImmutable $dateDebut
      ){
        if ($retourPrevu <=  $dateDebut) { //vérifie l'ordre et si les dates sonts cohérentes
    throw new InvalidArgumentException("La date est incohérente");
}
      }
    public function joursRestants(DateTimeImmutable $aujourdhui): int
    {
       return (int) $aujourdhui->diff($this->retourPrevu)->format('%r%a'); //prend en compte les heures et les jours
    }
}
$equipement = new Equipement('PC-01');
$emprunteur = new Emprunteur("Mélodie");
$dateDebut= new DateTimeImmutable("2026-12-01");
$retourPrevu = $dateDebut->modify("+".$equipement->dureeMaxJours()."days");
$pret = new Pret($equipement, $emprunteur, $retourPrevu, $dateDebut);

// echo $pret->joursRestants(new DateTimeImmutable()).PHP_EOL; 


echo "Début : {$dateDebut->format("d/m/Y")}".PHP_EOL;
echo "Fin : {$retourPrevu->format("d/m/Y")}".PHP_EOL;
