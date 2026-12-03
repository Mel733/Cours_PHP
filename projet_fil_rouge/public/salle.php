<?php
declare(strict_types=1);

class Salle implements Empruntable {
     public function __construct(
        private  readonly string $nom,
        private int $capacity = 20,
        private bool $videoProjecteur = false,
        private bool $disponible = true,


     ){
      if($this->capacity <= 0){
         throw new LogicException("La capacité ne peut etre 0 ou négative");
      }
      $this->capacity = $capacity;
     }

     public function getCapacity():int{
      return $this->capacity;
     }
     
  
   public function estDisponible(): bool
   {
      return $this->disponible;
   }

   
   public function dureeMaxJours(): int
   {
      return 2;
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

   public function reserver():bool{
     if($this->disponible==false){
      throw new LogicException("Salle deja reserver");

     }
     $this->disponible = false;
     return $this->disponible;
   }
   public function liberer():bool{
     if($this->disponible==true){
      throw new LogicException("Salle deja libre");

     }
     $this->disponible = true;
     return $this->disponible;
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


