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

$salle1 = new Salle("Ampitéatre", 120, true);
$salle1 -> chargerCapicty(40);
$salle2 =new Salle("Labo",);
$salle3 = new Salle("B21", 24, false);

echo $salle1->decrire().PHP_EOL;
echo $salle2->decrire().PHP_EOL;
echo $salle3->decrire().PHP_EOL;
