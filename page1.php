<?php
session_start( );
$NbreAlea=rand(0,100);
$_SESSION['nbralea']=$NbreAlea;
echo $_SESSION['nbralea']
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Jeu du Plus ou Moins</title>
    <link rel="stylesheet" href="/css/jeu.css" />
</head>
<body>

<h1>Voici le Jeu du Plus ou Moins </h1>

<h2>Les regles :</h2>

<h3>Ce jeu consiste à demander au joueur de deviner un nombre compris
    entre 0 et 100 généré par l'application de manière  aléatoire à chaque
    partie. Ce jeu sera composé de 3 pages </h3>

<form action="page2.php"  method="post">
    <button>Jouer</button>

</body>
