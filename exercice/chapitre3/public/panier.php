<?php
declare (strict_types=1);

class LignesCommande{

public function __construct(private string $article, private float $prixUnitaire, private int $quantite=1)
{
    if($this->quantite <1){
        throw new LogicException("La quantite est de minimum 1");
    }}


    public function total():float{
       return $this->prixUnitaire * $this->quantite;
    }

    public function getArticle(){
        return $this->article;
    }
}

$catalogue = [new LignesCommande("enceinte", 45.80, 1), new LignesCommande("stylo", 1.70, 8), new LignesCommande("GTA6",70, 1), new LignesCommande("Eau", 3.50, 5)];
$total = array_sum(array_map(fn(LignesCommande $ligne )=>$ligne->total(), $catalogue));

$lignePlusChere = array_reduce($catalogue, fn($max, $ligne) => ($max === null || $ligne->total() > $max->total()) ? $ligne :$max);


$audessus = array_filter ($catalogue, fn(LignesCommande $ligne) => $ligne->total()>20);
$noms = array_map(fn(LignesCommande $ligne)=>$ligne->getArticle(), $audessus);
echo "Total : {$total} euro".PHP_EOL;
echo "Article le plus chere : {$lignePlusChere->getArticle()} ({$lignePlusChere->total()}) ".PHP_EOL;
echo "Article au dessus de 20 euro :". implode(', ', $noms);