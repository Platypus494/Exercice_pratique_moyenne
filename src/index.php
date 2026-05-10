<?php /*
function square(int $x, int $multiplicator){
return ($x *$x)*$multiplicator;
}

echo square(2,2);*/

function calculerMoyenne(int $note1, int $note2, int $note3)
{
    return ($note1 + $note2 + $note3) / 3;
}

function afficherResultat(string $nom, float $moyenne)
{
    if ($moyenne >= 10) {
        echo "$nom - moyenne suffisante ($moyenne) <br>";
    } else {
        echo "$nom - moyenne insuffisante ($moyenne) <br>";
    }
}

//Exemple
echo "<h1>Exercice Moyenne</h1>";
afficherResultat("Alice", calculerMoyenne(10, 15, 20));
afficherResultat("John", calculerMoyenne(10, 10, 10));
afficherResultat("Billy", calculerMoyenne(0, 5, 10));
?>
