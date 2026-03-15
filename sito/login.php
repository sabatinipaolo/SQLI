<?php 
    session_start();

    require ("login_include.php");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
</head>
<body>


<?php   if ($_SERVER['REQUEST_METHOD'] === 'POST'): 
            
            $user = $_POST['user'];
            $password = $_POST['password'];

            $risultato = autentica($user,$password);

            if ( $risultato["success"] ) :

                login_ok($user,$risultato["ruolo"],$_SESSION["pagina_provenienza"]);
            else:
                mostra_form_e_messaggio("Utente e/o password non validi, riprova");
            endif;
        else:
            if (isset($_SESSION["messaggio"])):
                    $messaggio=$_SESSION["messaggio"];
            else:
                    $messaggio="";
            endif;
            mostra_form_e_messaggio($messaggio);
        endif;
?>

<?php include ("footer.php") ?>

</body>
</html>