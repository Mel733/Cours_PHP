<?php
declare(strict_types=1);

class Produit
{
    public function __construct(
        public string $nom,
        public float $prix,
        public int $stock = 0,
    ) {}
}

$a = new Produit('Stylo', 1.5);                 // 1. Marche
$b = new Produit('Stylo', '1.5');               // 2. Ne marche pas car prix en str
$c = new Produit('Cahier');                     // 3. Ne marche pas car le prix manque
$d = new Produit('Cahier', 3);                  // 4. Marche
$e = new Produit(prix: 2.0, nom: 'Gomme');      // 5.Marche
$f = new Produit('Règle', 1.2, 4.0);            // 6. Ne marche pas le stock en float
