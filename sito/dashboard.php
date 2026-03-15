<?php session_start(); 

    include ("autorizzazione.php");

    if ( ! is_autorizzato(basename(__FILE__))){
        $_SESSION["pagina_provenienza"]=basename(__FILE__);
        $_SESSION["messaggio"]=" La pagina cui tentativi di accedere è privata !";
        header(("location:login.php"));
    }
    require ("connessione_db.php");
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sql inj</title>
</head>

<body>
    <?php include "header.php" ;?>
                <main>
                    <h1> DASHH BOARD</h1>
                    <p> puoi vederne il contenuto perché il ruolo è admin</p>
                    <p> Agli admin è consentito, vedere gli utenti</p>

                    <?php
                        $sql = "SELECT * FROM utenti";
                        $result = $connessione->query($sql);
                        if ($result->num_rows > 0) {

                            while ($row = $result->fetch_assoc()) {
                                echo  $row["username"] . " " . $row["ruolo"] . " " . "<br>";
                            }
                            echo "<br>";
                        } 
                    ?>

                </main>

    <?php
    include ("footer.php"); 
    ?>

</body>

</html>