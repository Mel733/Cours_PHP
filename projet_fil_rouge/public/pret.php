<?php
declare(strict_types=1);
class Pret
{     private bool $etatPret = false;
      public function __construct(
    private Equipement $equipement,
    private Emprunteur $emprunteur,
    private DateTimeImmutable $retourPrevu,
    private DateTimeImmutable $dateDebut
      ){
        $this->equipement->sortir();
        if ($retourPrevu <=  $dateDebut) { //vérifie l'ordre et si les dates sonts cohérentes
    throw new InvalidArgumentException("La date est incohérente");
}
      }
    public function joursRestants(DateTimeImmutable $aujourdhui): int
    {
       return (int) $aujourdhui->diff($this->retourPrevu)->format('%r%a'); //prend en compte les jours
    }

  public function estEnRetard(DateTimeImmutable $aujourdhui): bool {
    $aujourdhui = new DateTimeImmutable();
    if($aujourdhui>$this->retourPrevu){
        return true;
    } else{
        return false;
    }
  }

  public function getEmprunteur():Emprunteur{
      return $this->emprunteur;
  }
  
  public function getEtatPret(){
    return $this->etatPret;
  }

//false = prêt actif (équipement emprunté).
//true = prêt clôturé (équipement rendu).
  public function cloturer():bool{
    if($this->etatPret=== true){
      throw new LogicException("Le pret est deja cloturé");
        
    }
        $this->etatPret = true;
        $this->equipement->rentrer();
        return $this->etatPret;

  }


  
}