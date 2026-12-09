
<?php

$palvelin = "localhost";

$kayttaja = "root";

$salasana = "";

$tietokanta = "peli-lista";

$yhteys = mysqli_connect($palvelin, $kayttaja, $salasana, $tietokanta);

// Tarkistetaan tietokantayhteys
if (!$yhteys) {
    die("Tietokantayhteys epäonnistui: " . mysqli_connect_error());
}

// Asetetaan merkistö
mysqli_set_charset($yhteys, "utf8mb4");

// Asetetaan aikavyöhyke
date_default_timezone_set('Europe/Helsinki');

?>