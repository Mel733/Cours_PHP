<?php
declare(strict_types=1);//type strict
class Emprunteur {  //class emprunteur
     

    public function __construct( // son constructeur, ce qui sera demandé pour la création d'un emprunteur
        private readonly string $nom, //le nom en readonly et private(il ne change pas de valeur après la création et on peut pas y accéder en dehors de la classe)
       private readonly string $email,) {//pareil mais pour l'email
             
     
        if (!filter_var(strtolower($email), FILTER_VALIDATE_EMAIL)){ //on crée une copie de l'email en minuscules et on vérifie s'il est invalide
             throw new LogicException("L'adresse mail {$email}, n'est pas valide");//si oui on lance une erreur de logique disant que l'email est invalide
        } 
           
        
        } 


        
  
        }