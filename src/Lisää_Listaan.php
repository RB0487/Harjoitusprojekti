<?php
require_once('../SQL/db.php');

$virhe = '';
$viesti = '';

$kayttaja = '';
$peli_nimi = '';
$peli_tunnit = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $kayttaja = trim($_POST['kayttaja']);
    $peli_nimi = trim($_POST['peli_nimi']);
    $peli_tunnit = trim($_POST['peli_tunnit']);

    if (
        $kayttaja == '' ||
        $peli_nimi == '' ||
        $peli_tunnit == ''
    ) {
        $virhe = "Täytä kaikki kentät.";
    }

    if ($virhe == '') {

        $sql = "INSERT INTO lista
                (`Käyttäjä`, `Peli-nimi`, `Peli-tunnit`)
                VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($yhteys, $sql);

        if ($stmt) {

            mysqli_stmt_bind_param(
                $stmt,
                "sss",
                $kayttaja,
                $peli_nimi,
                $peli_tunnit
            );

            if (mysqli_stmt_execute($stmt)) {
                $viesti = "Peli lisättiin onnistuneesti.";

                $kayttaja = '';
                $peli_nimi = '';
                $peli_tunnit = '';

            } else {
                $virhe = "Tallennus epäonnistui.";
            }

            mysqli_stmt_close($stmt);

        } else {
            $virhe = "Tietokantayhteys epäonnistui.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fi">

<head>
    <meta charset="UTF-8">
    <title>Lisää pelejä</title>
    <link rel="stylesheet" href="Styles.css">
</head>

<body>
<div class="Headline">
    <h1>Lisää peli</h1>

    <p>Älä käytä oikeaa nimeäsi. Käytä jonkinlaista salanimeä.</p><br>
    
</div>
<br>
<?php if ($virhe != '') { ?>
    <p class="viesti virhe">
        <?= htmlspecialchars($virhe) ?>
    </p>
<?php } ?>

<?php if ($viesti != '') { ?>
    <p class="viesti">
        <?= htmlspecialchars($viesti) ?>
    </p>
<?php } ?>

<div class="forum">
    <form method="post" >

        <p>
         <label>Käyttäjänimi:</label>
         <input type="text" name="kayttaja"
               value="<?= htmlspecialchars($kayttaja) ?>">
        </p>

        <p>
            <label>Pelin nimi:</label>
            <input type="text" name="peli_nimi"
               value="<?= htmlspecialchars($peli_nimi) ?>">
        </p>

        <p>
            <label>Pelitunnit:</label>
            <input type="number" name="peli_tunnit"
               min="0" step="0.5"
               value="<?= htmlspecialchars($peli_tunnit) ?>">
        </p>

        <input type="submit" value="Lisää peli" class="search_button">

    </form>
</div>
<br>
<p class="Menu"> 
    <a href="../index.php">Takaisin</a> 
</p>

</body>
</html>