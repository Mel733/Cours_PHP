<?php
declare(strict_types=1);


enum StatutPret : string{
  case EnCours = "en cours";
  case Cloturer = "cloturer";
  case EnRetard = "en retard";

  }
class Pret
{     private bool $etatPret = false; //l'état du prêt est false
      public function __construct(
    private Equipement $equipement, //les propriétés demandées lors de la création d'un objet prêt
    private Emprunteur $emprunteur,
    private DateTimeImmutable $dateDebut,
    private DateTimeImmutable $retourPrevu
      ){
        
        if ($retourPrevu <=  $dateDebut) { //vérifie l'ordre et si les dates sont cohérentes
    throw new InvalidArgumentException("La date est incohérente"); // si non erreur
     }
      $this->equipement->sortir(); //si les dates sont bonne, on sort l'équipement avec sa méthode
      }
    public function joursRestants(DateTimeImmutable $aujourdhui): int //méthode pour calculer les jours restants
    {
       return (int) $aujourdhui->diff($this->retourPrevu)->format('%r%a'); //retourne les jours en int et calcule $aujourdhui et retourPrevu
       //%r -> met un - si la date de retour est dépassé
       //%a-> le nombre de jours
    }

 
 

  public function estEnRetard(DateTimeImmutable $aujourdhui): bool { //méthode pour savoir si le prêt est en retard
   return $aujourdhui > $this->retourPrevu;
  }
public function statut(DateTimeImmutable $aujourdhui): StatutPret{
        if($this->etatPret == true){
          return StatutPret:: Cloturer;
        } else if($this->estEnRetard($aujourdhui)){
          return StatutPret :: EnRetard;
        } else {
          return StatutPret ::EnCours ;
        }
 }
  public function getEmprunteur():Emprunteur{ //méthode getter pour l'emprunteur
      return $this->emprunteur; //on return l'emprunteur car il est privé, cette méthode servira en dehors de la classe
  }
  
  public function getEtatPret():bool{
    return $this->etatPret; //pareil mais pour l'état du prêt
  }

//false = prêt actif (équipement emprunté).
//true = prêt clôturé (équipement rendu).
  public function cloturer():bool{
    if($this->etatPret=== true){ //si l'état est true
      throw new LogicException("Le prêt est déjà clôturé"); //message d'erreur
        
    }
        $this->etatPret = true;//sinon on le passe à true
        $this->equipement->rentrer(); // on appelle la méthode rentrer d'équipement
        return $this->etatPret; // on return l'état

  }


  
}


 