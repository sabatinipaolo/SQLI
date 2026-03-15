<?php session_start() ?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>sql inj</title>
</head>

<body>
<?php include "header.php";
      $_SESSION["pagina_provenienza"]="index.php";
?>

    <main>
        <h1> Pagina principale </h1>
    </main>

<?php include ("footer.php") ?>

</body>
</html>