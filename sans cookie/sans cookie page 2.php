<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jeu du Plus ou Moins</title>
    <link rel="stylesheet" href="/css/jeu2.css" />
</head>
<body>

<?php
$NbreAlea=$_POST["nbr1"];
echo "$NbreAlea"
?>

<form action="page3.php" method="post">
    <input type="hidden" id="nbr1" name="nbr1" value="<?php echo $NbreAlea;?>">
    <input type="number" id="nbr2" name="nbr2" aria-valuemax="100" aria-valuemin="0" required placeholder="Entrez un nombre">
    <button>Valider</button>
</form>
</body>
