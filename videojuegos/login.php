<?php
session_start();
include("config/database.php");

$error = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    //Recortar espacios  a la izq y derecha del nombre
    $username = trim($_POST["username"]);
    $password = $_POST["password"];

    // Comprobar si el usuario está en la base de datos
    $sql = "SELECT * FROM users WHERE username = ?";
    $stmt = $connection->prepare($sql);
    $stmt->execute([$username]);

    $user = $stmt->fetch(PDO::FETCH_ASSOC);



    if ($user && password_verify($password, $user["password"])) {

        // Inicio de sesión con éxito
        //$_SESSION["id_user"] = $user["id_user"];
        $_SESSION["username"] = $user["username"];
        $_SESSION["password"] = $user["password"];

        // Redirigir al usuario
        header("Location:/videojuegos/index.php");
        exit();

    } else {

        $error = "Incorrect username or password. Make sure both fields are correct and not empty.";

    }
}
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

        <h1>Login</h1>

        <?php
        if ($error != "") {
            echo $error;
        }
        ?>

        <form method="post">

            <input type="text" name="username" placeholder="Username" required>

            <input type="password" name="password" placeholder="Password" required>

            <button type="submit">
                Login
            </button>

        </form>


        <h3>
            Don't have an account?
            <a href="/videojuegos/register.php">
                Register
            </a>
        </h3>

    </main>

    <?php include("template/footer.php"); ?>

</body>

</html>