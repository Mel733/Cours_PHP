<?php
class Equipement
{
    public string $reference;
    public string $libelle;
    public bool $disponible = true;
    public int $nbEmprunt = 0;

    public function sortir(): bool{
         if($this->disponible == false){
            return false;
         } else{
            $this->nbEmprunt += 1;
            $this->disponible = false;
            return true ;
         }        
       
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
        if($this->disponible == false){
            return "{$this->reference} || {$this->libelle} || préter || {$this->nbEmprunt} emprunts";
        } else{
            return "{$this->reference} || {$this->libelle} || libre || {$this->nbEmprunt} emprunt";
        }
        
    }

    
}





$pc = new Equipement('PC-01', 'Portable Dell');
$pc->sortir();
$pc->sortir();   // LogicException : PC-01 est déjà sorti
$pc1 = new Equipement();
$pc1->reference = 'PC-01';
$pc1->libelle = 'Portable Dell';
$pc1 -> sortir();
var_dump($pc1->disponible);
$pc1 -> sortir();
var_dump($pc1->disponible);
$pc1 -> rentrer();
$pc1 -> sortir();
echo $pc1 -> decrire();



$pc2 = new Equipement();
$pc2->reference = 'PC-02';
$pc2->libelle = 'MacBook Air';
