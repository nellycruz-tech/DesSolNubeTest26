<?php

    function conexion(){

    $host = "host=dpg-da7p4r67bikc73auho8g-a.oregon-postgres.render.com";
    $port = "port=5432";
    $dbname = "dbname=test_db_9vb8";
    $user = "user=test_db_9vb8_user";
    $password = "password=8hRTQ4kMIjTVm17ppe17GoZpWafFDzao";

    $db = pg_connect("$host $port $dbname $user $password");

    return $db;
}
?>

