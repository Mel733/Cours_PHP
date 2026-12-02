<?php
class Livre{

    public function __construct(
        public readonly string $auteur,
        public readonly string $nom,
        public readonly int $nbPages

    ){}

    public function resume() : string{
        return "Auteur : {$this->auteur} , Nom : {$this->nom}, Nombre de pages : {$this->nbPages}";
    }
}


class Etagere_livre{
    private array $tableau = [];
    public int $nbLivres = 0;
    public int $totalPages = 0;
    public function ajouterLivre(Livre $livre): array{
        $this->tableau[]=$livre;
        return $this->tableau;
    }

    public function getTableau(): array{
        return $this->tableau;
    }

    public function nombreLivre():int{
        $nb = 0;
        foreach($this->tableau as $l){
            $nb +=1;
        }
        $this->nbLivres = $nb;
        return $this->nbLivres;
    }

    public function nbPages():int{
        $total = 0;
        foreach($this->tableau as $l){
            $total += $l->nbPages;
        }
        $this->totalPages = $total;
        return $this->totalPages;
    }

    public function decrire():string{
        return "Il y a {$this->nbLivres} livres et au total : {$this->totalPages} pages";
    }
}
$livre = new Livre("Saint-Exupery", "Petit-Prince", 96);
echo $livre->resume(). PHP_EOL;

$livre2 = new Livre("Tolkien", "Seigneur des anneaux", 300);
$etagere = new Etagere_livre();
$etagere-> ajouterLivre($livre);
$etagere -> ajouterLivre($livre2);
$liste = $etagere->getTableau();
foreach ($liste as $l){
   echo $l->resume(). PHP_EOL;
}
$etagere->nombreLivre();
$etagere->nbPages();
echo $etagere->decrire();