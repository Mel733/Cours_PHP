<?php
/*
declare(strict_types=1);

class Produit
{
    public function __construct(public string $nom) {}
}

class ProduitBio extends Produit
{

public function __construct(string $nom){
   parent::__construct($nom);
}
  

    public function etiquette(): string
    {
        return strtoupper($this->nom) . ' (BIO)';
    }
}*/



declare(strict_types=1);

class Produit
{
    public function __construct(private string $nom) {}

    public function getName():string{
        return $this->nom;
    }
}

class ProduitBio extends Produit
{
    public function etiquette(): string
    {
        return strtoupper($this->getName()) . ' (BIO)';
    }
}

echo (new ProduitBio('Miel'))->etiquette();

