<?php
$nom2 = $_POST['nbr2'];
$nom1 = $_POST['nbr1'];
if ($nom1<$nom2){
    echo "ton nombre est trop grand !";
}
elseif ($nom1>$nom2){
    echo "tom nombre est trop petit !";
}
else{
    echo "ton nombre est correcte !";
}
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

<form action="page2.php" method="post">
    <input type="hidden" id="nbr1" name="nbr1" value="<?php echo $nom1;?>">
    <button type="submit" name="envoyer">Rejouer</button>
</form>

</body>

