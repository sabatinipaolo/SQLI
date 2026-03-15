<?php 
    
    function is_autorizzato($pagina){
        $pagine_protette=[
            "privata.php" => ["NORMAL","ADMIN"],
            "dashboard.php" => "ADMIN"
        ];

        
        if ( !isset( $pagine_protette[$pagina]) ){
            return true;
        }

        if ( in_array( $_SESSION["user_ruolo"],$pagine_protette)){
                return true;
        }

        return false;

    }

?>



        