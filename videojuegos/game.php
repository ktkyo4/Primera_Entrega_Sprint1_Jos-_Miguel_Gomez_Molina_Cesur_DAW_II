<?php
include("config/database.php");

$id = $_GET["id"];

// Query Datos
$sql = "SELECT * FROM videogames WHERE id_game = '$id'";

$result = $connection->query($sql);

$game = $result->fetch(PDO::FETCH_ASSOC);


// Query Género
$sqlGenres = "SELECT genre_name FROM genre 
JOIN gamegenres ON genre.id_genre = gamegenres.id_genre 
WHERE gamegenres.id_game = '$id'";

$resultGenres = $connection->query($sqlGenres);


// Query Devs
$sqlDevs = "SELECT dev_name FROM developers 
JOIN gamedevs ON developers.id_developer = gamedevs.id_developer 
WHERE gamedevs.id_game = '$id'";

$resultDevs = $connection->query($sqlDevs);


// Query Plataformas
$sqlPlatforms = "SELECT platform_name FROM platform 
JOIN gameplatforms ON platform.id_platform = gameplatforms.id_platform 
WHERE gameplatforms.id_game = '$id'";

$resultPlatforms = $connection->query($sqlPlatforms);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PlayList</title>
</head>

<body>

    <?php include("template/header.php"); ?>


    <main>

        <div class="game">




            <!-- Datos -->
            <div class="game-info">

                <h1>
                    <?php echo $game["title"]; ?>
                </h1>

                <!-- Imagen del juego -->
                <div class="game-image">

                    <img src="" alt="<?php echo $game['title']; ?>">

                </div>


                <p>
                    <strong>Release Date:</strong>
                    <?php echo $game["release_date"]; ?>
                </p>


                <p>
                    <strong>Description:</strong>
                </p>

                <p>
                    <?php echo $game["description"]; ?>
                </p>



                <h3>Genre(s):</h3>

                <ul>

                    <?php
                    while ($genre = $resultGenres->fetch(PDO::FETCH_ASSOC)) {
                        ?>

                        <li>
                            <?php echo $genre['genre_name']; ?>
                        </li>

                        <?php
                    }
                    ?>

                </ul>



                <h3>Developer(s):</h3>

                <ul>

                    <?php
                    while ($developer = $resultDevs->fetch(PDO::FETCH_ASSOC)) {
                        ?>

                        <li>
                            <?php echo $developer['dev_name']; ?>
                        </li>

                        <?php
                    }
                    ?>

                </ul>



                <h3>Platform(s):</h3>

                <ul>

                    <?php
                    while ($platform = $resultPlatforms->fetch(PDO::FETCH_ASSOC)) {
                        ?>

                        <li>
                            <?php echo $platform['platform_name']; ?>
                        </li>

                        <?php
                    }
                    ?>

                </ul>


            </div>

        </div>


    </main>


    <?php include("template/footer.php"); ?>


</body>

</html>