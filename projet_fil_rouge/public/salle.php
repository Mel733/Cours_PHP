<?php
declare(strict_types=1);

class Salle {
     public function __construct(
        public  readonly string $nom,
        public int $capacity = 20,
        public bool $videoProjecteur = false,

     ){}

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

$salle1 = new Salle("Ampitéatre", 120, true);
$salle2 =new Salle("Labo",);
$salle3 = new Salle("B21", 24, false);

echo $salle1->decrire().PHP_EOL;
echo $salle2->decrire().PHP_EOL;
echo $salle3->decrire().PHP_EOL;
