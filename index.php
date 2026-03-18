<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <title>Min PHP-sida</title>
</head>
<body>

<h2>Vem är du?</h2>

<form method="post">
    Namn: <input type="text" name="namn" required><br><br>
    Ålder: <input type="number" name="alder" required><br><br>
    <button type="submit">Skicka</button>
</form>

<?php
require "db.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $namn = htmlspecialchars($_POST["namn"]);
    $alder = (int) $_POST["alder"];

    if (!empty($namn) && $alder > 0) {

        $saved = add_person($db, $namn, $alder);

        if ($saved) {
            echo "<h3>Hej $namn! Du är $alder år gammal och har sparats i databasen.</h3>";
        } else {
            echo "<h3>Något gick fel vid sparandet.</h3>";
        }

    } else {
        echo "<h3>Fyll i både namn och ålder.</h3>";
    }
}
?>

</body>
</html>