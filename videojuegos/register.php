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
        <h1> Register </h1>
        <h2>
            <?php
            include("config/database.php");

            if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                //Recortar espacios  a la izq y derecha del nombre
                $username = trim($_POST["username"]);
                $password = $_POST["password"];
                //$role = $_POST['role'];
            

                // Hash de contraseña para seguridad
                $hash_password = password_hash($password, PASSWORD_BCRYPT);

                //Insertar en la base de datos users
                $sql = "INSERT INTO users (username, password) VALUES (?, ?)";
                $stmt = $connection->prepare($sql);
                $stmt->execute([$username, $hash_password]);

                echo "User registered succesfully. </br>";

            }
            ?>

            <form method="post">
                <input type="text" name="username" placeholder="Username" required>
                <input type="password" name="password" placeholder="Password" required>
                <button type="submit">Register</button>
            </form>
        </h2>
    </main>

    <?php include("template/footer.php"); ?>
</body>

</html>