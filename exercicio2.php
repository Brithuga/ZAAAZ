<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <form method="POST">
        <LAbel>Digite um numero</LAbel><br>
        <input type="number" name="num"><br>
        <button type="submit">Calcular</button>
        <?php
    
  
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        
        $num = $_POST['num'];

       
        if ($num > 0  && $num <= 12) {
             if ($num == 1) {
            echo "seu mês é Janeiro";
        } else if ($num == 2) {
            echo "seu mês é Fevereiro";
        } else if ($num == 3) {
            echo "seu mês é Março";
        }else if ($num == 4) {
            echo "seu mês é Abril";
        }else if ($num == 5) {
            echo "seu mês é Maio";
        }else if ($num == 6) {
            echo "seu mês é Junho";
        }else if ($num == 7) {
            echo "seu mês é Julho";
        }else if ($num == 8) {
            echo "seu mês é Agosto";
        }else if ($num == 9) {
            echo "seu mês é Setembro";
        }else if ($num == 10) {
            echo "seu mês é Outubro";
        }else if ($num == 11) {
            echo "seu mês é Novembro";
        }else if ($num == 12) {
            echo "seu mês é Dezembro";
        }
      
        }
    }
            
         
    
    ?>
    </form>
</body>
</html>