<?php 
declare (strict_types=1);

interface Allumable{
    public function allumer();
    public function eteindre();
    public function estAllume():bool;

}

interface Reglable{
   public function regler(int $niveau);
   public function niveau(): int;
}

class Lampe implements Allumable, Reglable{
    private bool $estAllumer = false;
    public function __construct(private int $niveauLampe)
    {
      if($this->niveauLampe >100 || $this->niveauLampe <0){
        throw new LogicException("Niveau entre 0 et 100 requis");
      }
    }

   
    public function allumer()
    {
   
        $this->estAllumer = true;
        return $this->estAllumer;
    }


    public function eteindre()
    {
        if($this->estAllumer == false){
            throw new LogicException("Lampe deja eteinte");
        }
        $this->estAllumer = false;
        return $this->estAllumer;
        
    }

    public function estAllume(): bool
    {
        return $this->estAllumer;
    }

  
    public function regler(int $niveau)
    {
        if($niveau > 100 || $niveau<0){
            throw new LogicException("Le niveau ne peux pas depasser 100 ou aller en dessous de 0");
        }
        $this->niveauLampe = $niveau;
        return $this->niveauLampe;
    }

   
   public function niveau(): int
   {
    return $this->niveauLampe;
   }

   public function decrire():string{
    $etat = $this->estAllumer ? "Allumé" : "Eteinte";
    return "Lampe : {$this->niveauLampe} niveau || {$etat}";
   }
}


class Radio implements Allumable{
     private bool $estAllumerRadio = false;
    public function __construct(private int $niveauRadio)
    {
      if($this->niveauRadio >100 || $this->niveauRadio <0){
        throw new LogicException("Niveau entre 0 et 100 requis");
      }
    }

     public function allumer()
    {
   
        $this->estAllumerRadio = true;
        return $this->estAllumerRadio;
    }


    public function eteindre()
    {
        if($this->estAllumerRadio == false){
            throw new LogicException("Lampe deja eteinte");
        }
        $this->estAllumerRadio = false;
        return $this->estAllumerRadio;
        
    }

    public function estAllume(): bool
    {
        return $this->estAllumerRadio;
    }

    public function decrire():string{
    $etat = $this->estAllumerRadio ? "Allumé" : "Eteinte";
    return "Radio : {$this->niveauRadio} niveau || {$etat}";
   }
}

function ambianceSoiree(Allumable ...$appareils)
{
   foreach($appareils as $a){
    $a-> allumer();
    if($a instanceof Reglable){
        $a->regler(30);
    }
   }
}

$lampe = new Lampe(12);
$lampe->allumer();
$radio = new Radio(56);
ambianceSoiree($lampe, $radio);
echo $lampe->decrire().PHP_EOL;
echo $radio->decrire().PHP_EOL;
