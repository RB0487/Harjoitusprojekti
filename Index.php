
<?php

require_once('sql/db.php');

// Search input
$nimi = $_GET['nimi'] ?? '';

// Sorting column
$sort = $_GET['sort'] ?? 'hours';

// Sorting direction
$direction = $_GET['direction'] ?? 'DESC';

// Allowed sorting columns
$columns = [
    'hours' => '`Peli-tunnit`',
    'game' => '`Peli-nimi`',
    'player' => '`Käyttäjä`'
];

// Check sorting column
if (!isset($columns[$sort])) {
    $sort = 'hours';
}

// Check sorting direction
if ($direction !== 'ASC' && $direction !== 'DESC') {
    $direction = 'DESC';
}

// Search and sort in the same SQL query
$sql = "SELECT * FROM lista
        WHERE `Käyttäjä` LIKE ?
        ORDER BY " . $columns[$sort] . " " . $direction;

$stmt = mysqli_prepare($yhteys, $sql);

$search = "%" . $nimi . "%";

mysqli_stmt_bind_param($stmt, "s", $search);

mysqli_stmt_execute($stmt);

$tulos = mysqli_stmt_get_result($stmt);

// Next sorting directions
$hoursDirection = ($sort === 'hours' && $direction === 'ASC') ? 'DESC' : 'ASC';

$gameDirection = ($sort === 'game' && $direction === 'DESC') ? 'ASC' : 'DESC';

$playerDirection = ($sort === 'player' && $direction === 'ASC') ? 'DESC' : 'ASC';

?>

<!DOCTYPE html>
<html lang="fi">

<head>
    <title>Harjoitusprojekti</title>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="src/Styles.css">
</head>

<body>
<div class="Headline">
    <h1>Harjoitusprojekti</h1>

    <!-- Sorting buttons -->

    <a href="?sort=hours&direction=<?= $hoursDirection ?>&nimi=<?= urlencode($nimi) ?>">
        <button class="sort_button">
            Sort by Hours
            <?= ($sort === 'hours' && $direction === 'DESC') ? '↓' : '↑' ?>
        </button>
    </a>

    <a href="?sort=game&direction=<?= $gameDirection ?>&nimi=<?= urlencode($nimi) ?>">
        <button class="sort_button">
            Sort by Games name
            <?= ($sort === 'game' && $direction === 'ASC') ? '↑' : '↓' ?>
        </button>
    </a>
      <a href="?sort=player&direction=<?= $playerDirection ?>&nimi=<?= urlencode($nimi) ?>">
        <button class="sort_button">
            Sort by Player
            <?= ($sort === 'player' && $direction === 'ASC') ? '↑' : '↓' ?>
        </button>
    </a>
    <br><br>
</div>
    

    <!-- Search bar -->
<div class="Search_bar">
    <form method="GET" action="" class="search">
        <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
        <input type="hidden" name="direction" value="<?= htmlspecialchars($direction) ?>">

        <input class="search_input"
            type="text"
            name="nimi"
            placeholder="Hae nimellä..."
            value="<?= htmlspecialchars($nimi) ?>"
        >

        <button type="submit" class="search_button">Hae</button>

        <a href="Index.php">Tyhjennä haku</a>
    </form>
</div>
    <br>

    <!-- Results table -->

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
                    <?= htmlspecialchars($rivi['Peli-tunnit']) ?>
                </td>
            </tr>

        <?php } ?>

    </table>

    <br>

    <div class="Menu">
        <a href="src/Lisää_Listaan.php">Lisää-listaan</a>
    </div>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>
