<?php
declare(strict_types=1);

interface Expediable{
public function fraisDePort(): float;
}

class Lettre implements Expediable{
     function fraisDePort(): float
{
        return 1.29;

}
}
class Colis implements Expediable{

public function __construct(private float $kg)
{
    if($this->kg<=0){
        throw new LogicException("Le colis doit etre positif");
    }
}


	public function fraisDePort(): float
    {
       return 4.99 + $this->kg * 0.5;
    }
}


class Pallette implements Expediable{
   
    public function fraisDePort(): float
    {
        return 35;
    }
}

$lettre = new Lettre();
$colis = new Colis(2);
$pallette = new Pallette;

echo "Lettre = {$lettre->fraisDePort()} euro".PHP_EOL;
echo "Colis = {$colis->fraisDePort()} euro".PHP_EOL;
echo "Palette = {$pallette->fraisDePort()} euro";