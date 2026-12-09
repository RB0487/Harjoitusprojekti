<h1> Harjoitusprojekti</h1>
<br>
<?php

require_once('sql/db.php');

// Haetaan kaikki asiakkaat sukunimen mukaan järjestettynä
$sql = "SELECT * FROM lista";

$tulos = mysqli_query($yhteys, $sql);

?>
<<!DOCTYPE html>
<html lang="fi">

<head>
    <title>shis</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../src/style.css">
</head>
<body>
    <table>

            <tr>
                <th>Pelaaja</th>
                <th>Peli</th>
                <th>Tunnit</th>
            </tr>

            <?php while ($rivi = mysqli_fetch_assoc($tulos)) { ?>

            <tr>

                <td>
                    <?= htmlspecialchars($rivi['Käyttäjä']) ?>
                </td>

                <td>
                    <?= htmlspecialchars($rivi['Peli-nimi']) ?>
                </td>

                <td>
                 <?= ($rivi['Peli-tunnit']) ?>
                </td>

            </tr>
            <?php } ?>  
    </table>
<p><a href="SQL/Lisää_Listaan.php">Lisää-listaan</a></p>
</body>