<?php
declare(strict_types=1);

class Salle {
     public function __construct(
        public  readonly string $nom,
        private int $capacity = 20,
        public bool $videoProjecteur = false,

     ){
      if($this->capacity <= 0){
         throw new LogicException("La capacité ne peut etre 0 ou négative");
      }
      $this->capacity = $capacity;
     }

     public function getCapacity():int{
      return $this->capacity;
     }
     

     public function chargerCapicty(int $nombre): int{
      if($nombre <=0){
         throw new InvalidArgumentException("Le nombre doit etre de minimum de 1");
      } else{
         $nouveau = $this->capacity + $nombre;
         $this->capacity =$nouveau;
         return $this->capacity;
      }
     }


     public function decrire():string{
        if ($this->videoProjecteur == true){
            $etat = "Possede un video projecteur";
            return "Nom salle {$this->nom} || Capacité : {$this->capacity} || {$etat}";
        } else {
             $etat = "Ne possède pas de video projecteur";
             return "Nom salle {$this->nom} || Capacité : {$this->capacity} || {$etat}";
        }
     }
}


class Reservation {

 public function __construct(
        private readonly Salle $salle,
        private readonly DateTimeImmutable $dateDebut,
        private readonly DateTimeImmutable $dateFin,
        private readonly string $intituller,
        private readonly int $nombrePersonnes,
       
    ) {

        if ($nombrePersonnes <= 0) {
            throw new LogicException("Nombre de personnes invalide");
        }

        if($this->dateDebut>=$this->dateFin){
         throw new LogicException("La date est incohérente");
        }

    }

    public function getSalle(){
      return $this->salle;
    }

  public function chevauche(Reservation $autre): bool{
   if($this->salle === $autre->salle && $this->dateDebut>$autre->dateDebut && $this->dateFin >$autre->dateDebut){
      return true;
   }
     return false;
  }

  public function getNombre(){
   return $this->nombrePersonnes;
  }
}


class Planning{
   private array $liste = [];
  


   public function reserver(Reservation $r): void{
      if($r->getNombre() > $r->getSalle()->getCapacity()){
         throw new LogicException("La capacité de la réservation n'est pas correct ");
      }
          foreach($this->liste as $existante){
               if($r->chevauche($existante)){
                  throw new LogicException("Reservation déja existante");
               }
            }
  $this->liste[]=$r;
      }


      public function pourSalle(Salle $s): array{
         $resulat = [];
         foreach($this->liste as $reservation){
            if($reservation === $s){
               $resulat[]=$s;
            }
         }
         return $resulat;
      }
   }


$salle1 = new Salle("Ampitéatre", 120, true);
$salle1 -> chargerCapicty(40);
$salle2 =new Salle("Labo",);
$salle3 = new Salle("B21", 24, false);


$debut = new DateTimeImmutable('10:00');
$fin = new DateTimeImmutable('12:00');
$debut1 = new DateTimeImmutable('12:00');
$fin1 = new DateTimeImmutable('14:00');
$debut2 = new DateTimeImmutable('11:00');
$fin2 = new DateTimeImmutable('13:00');

$reservation1= new Reservation($salle1, $debut, $fin, "reservation amphi", 150);
$reservation2= new Reservation($salle1, $debut1, $fin1, "reservation amphi", 150);
$reservation3= new Reservation($salle1, $debut2, $fin2, "reservation amphi", 150);

var_dump($reservation1->chevauche($reservation2));

$planning = new Planning();
try{
$planning->reserver($reservation1);

}catch(LogicException $e){
   echo $e->getMessage();
}

echo $salle1->decrire().PHP_EOL;
echo $salle2->decrire().PHP_EOL;
echo $salle3->decrire().PHP_EOL;
