<?php


$mensaje = "";


if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($username === 'admin' && $password === '1234') {
        $mensaje = "¡Inicio de sesión exitoso!";
    } else {
        $mensaje = "Nombre de usuario o contraseña incorrectos.";
    }

}


?>
<style>
body {
    font-family: Arial, sans-serif;
    background: #f4f4f4;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    min-height: 100vh;
}
form {
    background: #fff;
    padding: 2rem 2.5rem;
    border-radius: 8px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.08);
    display: flex;
    flex-direction: column;
    gap: 1.2rem;
    min-width: 320px;
}
label {
    font-weight: 500;
    margin-bottom: 0.3rem;
}
input[type="text"],
input[type="password"] {
    padding: 0.6rem;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 1rem;
    width: 100%;
    box-sizing: border-box;
}
input[type="submit"] {
    background: #007bff;
    color: #fff;
    border: none;
    padding: 0.7rem;
    border-radius: 4px;
    font-size: 1rem;
    cursor: pointer;
    transition: background 0.2s;
}
input[type="submit"]:hover {
    background: #0056b3;
}
h1 {
    color: #333;
    margin-bottom: 1.5rem;
}
</style>

<h1><?php echo $mensaje; ?></h1>

<form method="post" action="index.php">

    <label for="username">Nombre de usuario:</label>
    <input type="text" id="username" name="username" placeholder="Nombre de usuario" required>
    
    <label for="password">Contraseña:</label>
    <input type="password" id="password" name="password" placeholder="Contraseña" required>
    
    <input type="submit" value="Ingresar al sistema">
</form>
