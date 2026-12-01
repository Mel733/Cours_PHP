<?php
class Moteur{
    public function __construct(
        public int $puissance,
        public bool $etat,
    ){}

    public function demarre(){
       $this->etat = true;
       return $this->etat;
    }
}


class Voiture{
    public function __construct(
    )
    {}
}