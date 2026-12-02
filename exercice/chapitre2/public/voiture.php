<?php
class Moteur{
    public bool $etat= false;

    public function __construct(
        public int $puissance,
        
    ){}

    public function demarre(){
       $this->etat = true;
       return $this->etat;
    }

    public function estDemarre():string{
     return $this->etat;
     }
}


class Voiture{
    public function __construct(
        public Moteur $moteur,
        public string $nom,
    )
    {}

    public function demarrer():string{
        $this->moteur->demarre();
        return "la voiture {$this->nom} a {$this->moteur->puissance} chevaux";
    }

    public function estEnMarche():bool{
      return $this->moteur->estDemarre();

    }
}


$moteur = new Moteur(100);
$voiture = new Voiture($moteur, "Mercedes");
echo $voiture->demarrer().PHP_EOL;

if ($voiture->estEnMarche()) {
    echo "La voiture est en marche";
}