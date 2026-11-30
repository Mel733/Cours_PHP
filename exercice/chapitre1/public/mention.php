<?php
function mention(float $moyenne):string{
    if($moyenne >=16){
       return "Trés bien";
    } elseif ($moyenne >=14){
        return "Bien";
    }elseif ($moyenne >=12){
        return"Assez bien";
    } elseif($moyenne >=10){
      return"Passable";
    } else {
        return "Ajourné";
    }
}    

echo mention(12.0). PHP_EOL;
echo mention(15.0). PHP_EOL;
echo mention(9.0). PHP_EOL;
echo mention(16.0). PHP_EOL;
echo mention(17.0). PHP_EOL;