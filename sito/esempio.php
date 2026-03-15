<?php 
    require ("connessione_db.php");
?>


<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>esempio</title>
</head>

<body>

        <h1>vedi gli utenti di una citta</h1>
        <form method="POST" action="">
            <label for="citta">Città:</label>
            <input type="text" name="citta" required>
            <button type="submit">submit</button>
        </form>

        <?php
        if (isset($_POST["citta"])) {

            $sql= "SELECT username FROM utenti WHERE citta= '" . $_POST["citta"] . "'";
            $result = $connessione->query($sql);


            if ($result->num_rows > 0) {

                while ($row = $result->fetch_assoc()) {
                    echo  $row["username"]  . "<br>";
                }
                echo "<br>";
            } else {
                echo "Nessun risultato.";
            }
        }
        ?>

</body>