<?php
declare(strict_types=1);

class Lot
{
  private int $nombre;
    public function __construct(int $nombre)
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
        if($nouveau < 0){
            throw new LogicException("Le nombre de peut pas etre negatif");
        }
        $this->nombre = $nouveau;
        return $this->nombre;
            
    }
}

$cables = new Lot(10);
echo $cables->augmenter(12). PHP_EOL;
echo $cables ->retirer(3). PHP_EOL;
// echo $cables->retirer(20). PHP_EOL; //affiche l'erreur
