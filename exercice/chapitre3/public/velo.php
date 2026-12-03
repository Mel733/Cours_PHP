<?php
declare(strict_types=1);

class Velo{
    public function __construct(
       public readonly string $marque,
        private float $nbVitesse,
    )
    { 
    }
    public function decrire():string{
        return "{$this->marque} || {$this->nbVitesse} vitesses ";
    }



}


class VeloElectic extends Velo{
    public function __construct(
          string $marque,
          float $nbVitesse, 
          private float $autonomie,
       
      

    ){
        parent::__construct($marque, $nbVitesse);
    }

    public function decrire(): string
    {
        return parent::decrire(). "|| éléctrique {$this->autonomie} km";
    }
}



$liste = [ new Velo("BMX", 9), new VeloElectic("Moustache", 7, 70) ];

foreach($liste as $velo){
    echo $velo->decrire(). PHP_EOL;
}