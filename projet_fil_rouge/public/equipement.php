<?php
declare(strict_types=1);
class Equipement
{
    private string $reference;
    private string $libelle;
    private bool $disponible = true;
    private int $nbEmprunt= 0;
   
    public function __construct(string $reference, string $libelle)
{
    $this->reference = $reference;
    $this->libelle = $libelle;
}

   

      public function sortir(): bool{
          if (!$this->disponible) {
        throw new LogicException(
            "{$this->reference} est déjà sorti"
        );
    }
            $this->nbEmprunt += 1;
            $this->disponible = false;
            return true ;       
       
    }

     public function dureeMaxJours(): int{
        return 14;
    }

    public function rentrer():bool{
        if($this->disponible == true){
           return false;
        } else{
            $this->disponible = true;
            return true;
        }

    }

     public function decrire():string{
        $etat = $this->disponible ? 'libre' : 'prêté';
        if($this->disponible == false){
            return "{$this->reference} || {$this->libelle} ||{$etat} || {$this->nbEmprunt} emprunts";
        } else{
            return "{$this->reference} || {$this->libelle} || {$etat} || {$this->nbEmprunt} emprunt";
        }
        
    }
   
}




