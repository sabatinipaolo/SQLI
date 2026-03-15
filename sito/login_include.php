
<?php 
    require ("connessione_db.php");

    function mostra_form_e_messaggio( $messaggio ){
        include ("header.php");

        echo '      <h1>Login</h1>'."\n";
        echo '      <form method="POST" action="login.php">'."\n";
        echo '          <label for="user">User:</label>'."\n";
        echo '          <input type="text" name="user" required>'."\n";
        echo '          <br>'."\n";
        echo '          <label for="password">Password:</label>'."\n";
        echo '          <input type="password" name="password" required>'."\n";
        echo '          <br>'."\n";
        echo '          <button type="submit">Login</button>'."\n";
        echo '      </form>'."\n";
        echo '      <p>'. htmlspecialchars($messaggio).'</p>'."\n";
    }

    function login_ok( $user , $ruolo, $pagina ){
        
        $_SESSION["user_autenticato"]=$user;
        $_SESSION["user_ruolo"]=$ruolo;
        
        include ("header.php");

        echo '            <p>Login successful! Welcome,'. htmlspecialchars($user) .'</p>'."\n";
        echo '            <p> <a href="'. $pagina .'"> continua sul sito :'. $pagina.'</a>'."\n";
    }

    function autentica( $user , $password){
            $conn=$GLOBALS['connessione'];

            $sql = "SELECT * FROM utenti WHERE username = '$user' AND password = '$password'";

            $result = $conn->query($sql);

            if (mysqli_num_rows($result) > 0) {
                $row = $result->fetch_assoc();
                return [ "success" => true,
                         "ruolo" => $row["ruolo"],
                         "id" => $row["id"]
                        ];
            } else {
                return [ "success" => false ];

        
            }               
    }

?>    