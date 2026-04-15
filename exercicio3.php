<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
  <form method="POST">
    <label >DIGITE UMA NOTA</label>
    <input type="number" name="num">
  </form>
  <?php 
  
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $num = $_POST['num']; 

             if ($num < 0 || $num > 10) {
            echo "Sua nota é invalida, digite novamente!";
        }
            else {
               echo "Sua nota é Valida!!";
            }
  
        }
  
  
  ?>
</body>
</html>