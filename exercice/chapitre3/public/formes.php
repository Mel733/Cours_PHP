<?php
declare(strict_types=1);

abstract class Form{
  abstract public function aire():float;

  abstract public function nom():string;

  public function decrire():string{
    return "{$this->nom()} : ". round($this->aire(), 2)." cm2";
  }

}


class Cercle extends Form{
   public function __construct(
    private float $airCercle
   )
   {}

   public function getAircercle(){
     return $this->airCercle;
   }
   public function nom(): string{
    return "Cercle";
   }
   public function aire(): float{
    $calcule =  3.14 * ($this->getAircercle() * $this->getAircercle());
    return $calcule;
   }

  
   public function decrire(): string
   {
    return parent::decrire();
   }
}

class Rectangle extends Form{
  public function __construct(
    private float $largeur,
    private float $longueur
   )
   {}

   public function getLargeur(){
    return $this->largeur;
   }

   public function getLongeur(){
    return $this->longueur;
   }

   public function nom():string{
    return "Rectangle";
   }

  
   public function aire(): float{
    $calcule = $this->getLargeur() * $this->getLongeur();
    return $calcule;
   }


   public function decrire(): string
   {
    return parent::decrire();
   }
}

$liste = [new Cercle(1), new Rectangle(4, 2.5), new Cercle(2)];

$somme = 0;
foreach($liste as $forme){
    $somme += $forme->aire().PHP_EOL;
    echo $forme->decrire().PHP_EOL;
}

echo "Somme air : {$somme} cm2".PHP_EOL;