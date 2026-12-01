<?php
class Rectangle{
    public float $largeur;
    public float $longeur;

    public function aire():float{
        $aire = $this->largeur * $this->longeur;
        return $aire;
    }

    public function perimetre():float{
        $perimetre = 2*($this->largeur + $this->longeur);
        return $perimetre;
    }

    public function estCarre(): bool{
     $estCarre = false;
        if($this->longeur == $this->largeur){
             $estCarre = true;
             return $estCarre;
        } else{
            return $estCarre;
        }
    }
    
    public function decrire(): string{
      $aire = $this->aire();
     $perimetre =  $this->perimetre();
     $estCarre =  $this-> estCarre();
      if($estCarre == true){
        return "Carré de {$this->longeur} longueur {$this->largeur}largeur, aire : $aire, permimetre : $perimetre";
      } else{
        return "Rectangle de {$this->longeur}: longueur, {$this->largeur}: largeur, aire : $aire, permimetre : $perimetre";
      }
    }


}

$rectangle = new Rectangle();
$rectangle -> longeur = 12.8;
$rectangle -> largeur = 20.7;
$carre = new Rectangle();
$carre -> longeur = 8.5;
$carre -> largeur = 8.5;

echo $rectangle -> decrire(). PHP_EOL;
echo $carre -> decrire(). PHP_EOL;

