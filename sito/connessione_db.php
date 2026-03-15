<?php
$db_host = 'localhost';
$db_user = 'root';
$db_password = ''; 
$db_name = 'sqlinjection';

$connessione =mysqli_connect($db_host, $db_user, $db_password, $db_name);

if (!$connessione) {
    die('Connessione fallita: ' . mysqli_connect_error());
}

?>