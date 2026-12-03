<?php

declare(strict_types=1); //type strict

require_once __DIR__ . '/pret.php';
require_once __DIR__ . '/equipement.php';
require_once __DIR__ . '/emprunteur.php';
class RegistrePrets{
    public const MAX_EN_COURS = 3;
   private array $prets = [];   // tous les prêts dans un tableau privé

public function nbEnCours(Emprunteur $emp): int{ //méthode nombre prêts
    $enCours = 0; //initialisé à 0
    foreach ($this->prets as $p) { //pour chaque prêt dans le tableau
        if ($p->getEmprunteur() === $emp && !$p->getEtatPret()) { //si l'emprunteur est identique et que le prêt ne soit pas clôturé (false)
    $enCours++;
}
      
    }
      return $enCours; // à la fin on retourne la variable

   
}

  public function preter(Equipement $equi, Emprunteur $emp,  DateTimeImmutable $debut): Pret{ //méthode prêter, qui renvoie un objet prêt
    $retourPrevu = $debut->modify("+".$equi->dureeMaxJours()."days");
     if ($this->nbEnCours($emp) < self::MAX_EN_COURS) { //si le nombre de prêts de l'emprunteur est inférieur à 3
        $pret = new Pret( $equi, $emp,$debut, $retourPrevu); //on en crée un autre car il le peut
        $this->prets[]=$pret; //on l'enregistre dans le tableau
    } else{
        throw new LogicException("Le nombre de prêts ne doit pas dépasser". self::MAX_EN_COURS . "par personne"); //sinon erreur
    }
    
    return $pret; // on retourne l'objet
  }

}


