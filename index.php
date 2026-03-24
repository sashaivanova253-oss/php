<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Форма ввода данных</h3>
    <form action="" method = "post">
    <input type="text" name = "login" placeholder="login">
    <input type="password" name = "password" placeholder="password">
    <input type = "submit" value="Send">
    </form>
</body>
</html>



<?php
    $login = "user1";
    $password = "password";

    try{
        $conn = new PDO("mysql:host localhost",'kxnuzica', 'nD91j7');
        echo "Database connection established";
        $sql = "CREATE TABLE IF NOT EXISTS users (".
    "id INTEGER PRIMARY KEY AUTOINCREMENT,".
    "login VARCHAR(20) NOT NULL UNIQUE,".
    "password VARCHAR(20) NOT NULL".
");";
    $conn->exec($sql);
    echo "Database has been created";
    $sql = " INSERT INTO users (login, password) VALUES ('$login',  '$password');";
    echo "User created";
}catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();

    if(isset($_POST["login"])){
  
    $login = $_POST["login"];
}
if(isset($_POST["password"])){
  
    $password = $_POST["password"];
}

}
?>

     



    