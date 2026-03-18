<?php

$db = pg_pconnect("host=localhost dbname=books user=tester password=test");

if (!$db) {
    die("Kunde ej ansluta till databasen!");
}

function add_person($db, $name, $age)
{
    $query = pg_query_params(
        $db,
        "INSERT INTO people (name, age) VALUES ($1, $2)",
        [$name, $age]
    );

    if (!$query) {
        return false;
    }

    return true;
}