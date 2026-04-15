<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
    <label >Digite sua idade</label><br>
    <input type="number" name="idade"><br>
    <label >Digite seu nome</label><br>
    <input type="text" name="nome"><br>
<button type="submit">Calcular</button><br>
    </form>
    <?php
    
  
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'];
        $idade = $_POST['idade'];

       
        if ($idade >= 18) {
            echo "<p>$nome é maior de 18 e tem $idade anos.</p>";
        } else {
            echo "<p>$nome não é maior de 18 e tem $idade anos.</p>";
        }
    }
    ?>



</body>
</html>