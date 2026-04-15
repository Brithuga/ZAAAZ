<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="post">
        <label for=""> digite o primeiro numero</label>
        <input type="number" name="num1"><br>
        <label for=""> digite o primeiro numero</label>
        <input type="number" name="num2">
        <button type="submit">calcular</button>
    </form>
    
    <?php
     $num1 = $_POST['num1'];
    $num2 = $_POST['num2'];
     for ($i = $num1; $i <= $num2; $i++) {
    
   echo "$i ";
    }
    
    ?>
</body>
</html>