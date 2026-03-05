<?php session_start();
echo $_SESSION['nbralea']
?>
<!DOCTYPE html>

<html lang="fr">

<head>

    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jeu du Plus ou Moins</title>
    <link rel="stylesheet" href="/css/jeu3.css" />

</head>

<body>

<?php
$nom2 = $_POST['nbr2'];
$nom1 = $_SESSION['nbralea'];
if ($nom1 != $nom2){
    if ($nom1<$nom2){
        echo "ton nombre est trop grand !";
        echo'<form action="page2.php" method="post">
<input type="hidden" id="nbr1" name="nbr1" value="<?php echo $nom1;?>">
    <button type="submit" name="envoyer">Rejouer</button>
    </form>';
    }
    elseif ($nom1>$nom2){
        echo "ton nombre est trop petit !";
        echo'<form action="page2.php" method="post">
<input type="hidden" id="nbr1" name="nbr1" value="<?php echo $nom1;?>">
    <button type="submit" name="envoyer">Rejouer</button>
    </form>';
    }
}
else{
    echo "ton nombre est correcte !";
    echo'<form action="page1.php" method="post">
    <button type="submit" name="envoyer">Recommencer le jeu</button>
    </form>';
}
?>
</body>

