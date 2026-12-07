<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayList</title>
    <link rel="stylesheet" href="/videojuegos/css/style.css">
</head>

<body>

    <?php include("template/header.php"); ?>

    <main>

        <h1>Video Game Catalog</h1>

        <form method="GET" action="catalog.php">

            <input type="text" name="search" placeholder="Look for a game..."
                value="<?php echo isset($_GET['search']) ? $_GET['search'] : ''; ?>">

            <input type="submit" value="Search">

        </form>

        <div class="catalog">

            <?php
            // Incluir conexión a base de datos
            
            include("config/database.php");

            // Search bar
            //Ver si el usuario ha escrito algo en la search bar
            
            if (isset($_GET["search"]) && $_GET["search"] != "") {

                // Mantener el texto en la barra después de la busqueda
                $search = $_GET["search"];
                //Buscar juegos que tengan el texto que se ha introducido
                $sql = "SELECT * FROM videogames
                    WHERE title LIKE '%$search%'";

            } else {
                //Mostrar todo si no hay busqueda
                $sql = "SELECT * FROM videogames";

            }

            //Ejecutar la consulta
            $result = $connection->query($sql);

            while ($game = $result->fetch(PDO::FETCH_ASSOC)) {
                ?>

                <div class="game_cards">

                    <a href="game.php?id=<?php echo $game['id_game']; ?>">

                        <img src="img/dsremastered.jpg" alt="Game Cover Art">

                    </a>

                    <h2><?php echo $game['title']; ?></h2>

                </div>

                <?php
            }
            ?>

        </div>

    </main>

    <?php include("template/footer.php"); ?>

</body>

</html>