<?php session_start();
include ("autorizzazione.php");

if ( ! is_autorizzato(basename(__FILE__))){
    $_SESSION["pagina_provenienza"]=basename(__FILE__);
    $_SESSION["messaggio"]=" La pagina cui tentativi di accedere è privata !";
    header(("location:login.php"));
}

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
    <?php   if ( isset($_SESSION["user_autenticato"]) ) : 
    ?>
                <main>
                    <h1> Pagina Privata </h1>
                    <p> puoi vederne il contenuto perché loggato </p>
                </main>
    <?php   else : 
                $_SESSION["pagina_provenienza"]="privata.php";
                $_SESSION["messaggio"]=" La pagina cui tentativi di accedere è privata !";
                
            
            endif;
    
    include ("footer.php"); 
    ?>

</body>

</html>