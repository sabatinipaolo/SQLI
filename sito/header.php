    <header>
        <a href="index.php"> Home </a> &nbsp;
        <a href="pubblica.php"> Pubblica </a> &nbsp;
        <a href="privata.php"> Riservata</a> &nbsp;
        <?php   if (isset($_SESSION["user_autenticato"])): 
                    if ($_SESSION["user_ruolo"] ==="ADMIN"): 
                        echo '<a href="dashboard.php"> dashboard </a> &nbsp;'."\n";
                    endif; 
                        echo '        <span> '.$_SESSION["user_autenticato"].'  &nbsp;</span><a href="logout.php">Logout</a>'."\n";
                else: 
                    echo '<a href="login.php">Login</a>'."\n";
                endif; 
        ?>
    </header>
