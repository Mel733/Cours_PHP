<?php
class Abonnement{


    public function __construct(
     public DateTimeImmutable $dateDebut,
     public int $dureeAbonnement = 1,
    ){}
   
    public function fin(){
       $dateFin =  $this->dateDebut->modify("+".$this->dureeAbonnement."months");
       return $dateFin;
    }
     
    public function estActif(DateTimeImmutable $date): bool{
          if($date>=$this->dateDebut && $date <= $this->fin()){
            return true;
          }
          return false;
    }
}


$dateDebut = new DateTimeImmutable("2026-01-15");
echo "Début : {$dateDebut->format("d/m/Y")}";
$abo = new Abonnement($dateDebut, 3);
var_dump($abo->estActif(new DateTimeImmutable("2026-03-01")));
var_dump($abo->estActif(new DateTimeImmutable("2026-05-01")));
echo "Fin : " . $abo->fin()->format("d/m/Y") . "\n";
