<?php

require_once('db.php');

// Haetaan kaikki asiakkaat sukunimen mukaan järjestettynä
$sql = "SELECT * FROM lista";

$tulos = mysqli_query($yhteys, $sql);

?>
<<!DOCTYPE html>
<html lang="fi">

<head>
    <title>Lisää-Pelitiedostoja</title>
    <p>Älä käyttä sinun oikea nimeä käyttä salanimi </p>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../src/style.css">
</head>
