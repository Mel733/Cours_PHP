<?php
class Thermostat{
   private float $temperature=19;

     public function getTemparature() : float{
        return $this->temperature;
     }

     public function augmente(float $pas):float{
            if ($pas <= 0) {
                  throw new LogicException("Le pas doit être positif");
            }

           $nouveau = $this->temperature + $pas;
           if($nouveau>30){

            throw new LogicException("La température ne peux pas aller au dessus de 30");
            
            } 

            $this->temperature = $nouveau;
            return $this->temperature;

     }


     public function diminuer(float $pas): float{
       if ($pas <= 0) {
            throw new LogicException("Le pas doit être positif");
        }

       $nouveau = $this->temperature -$pas;
        if($nouveau <7){
           throw new LogicException("La température ne peux pas aller en dessous de 7");
        } 
        $this->temperature = $nouveau;
        return $this->temperature;
     }
}

$termostat1 = new Thermostat(); //19 de base
echo $termostat1->augmente(50). PHP_EOL;
echo $termostat1 ->diminuer(4.7).PHP_EOL;
