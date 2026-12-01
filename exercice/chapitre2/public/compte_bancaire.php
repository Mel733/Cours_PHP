<?php
declare(strict_types=1);

class compte_bancaire{
     public function __construct(
       public readonly int $numeroClient,
       public readonly string $titulaire,
       public float $solde = 0
     ){}

     public function creditez(float $montant):float{
        $this->solde += $montant;
        return $this->solde;
     }

     public function presentation():string{
        return "Moi c'est {$this->titulaire}, j'ai le numero client : {$this->numeroClient} et j'ai dans mon compte : {$this->solde} euro ";
     }
}

$compte1 = new compte_bancaire(12, "Mélodie");
$compte1 ->creditez(50);

echo $compte1->presentation();
