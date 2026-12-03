<?php
declare(strict_types=1);

class Lot
{
  
    public function __construct(private int $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre(): int{
        return $this->nombre;
    }

    public function augmenter(int $nb ) : int {
        $this->nombre += $nb;
         return $this->nombre ;
        
    }
    
    public function retirer(int $nb) : int{
        $nouveau = $this->nombre - $nb;
        if($nouveau <= 0 || $nouveau>$this->nombre){
            throw new LogicException("Le nombre de peut pas etre negatif ou ne eux pas etre au dessus du stock");
        }
        $this->nombre = $nouveau;
        return $this->nombre;
            
    }
}

$cables = new Lot(10);
echo $cables->augmenter(12). PHP_EOL;
echo $cables ->retirer(3). PHP_EOL;
// echo $cables->retirer(20). PHP_EOL; //affiche l'erreur
