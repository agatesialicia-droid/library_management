 <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sum</title>
</head>
<body>
    <form action="" method="post">
        <input type="number" name="n1" placeholder="enter the first number"><br>
        <input type="number" name="n2" placeholder="enter the second number"><br>
        <input type="submit" name="" value="submit">
            

    </form> 

    <?php
    if($_SERVER['REQUEST_METHOD'] == 'POST'){
        $n1=$_POST['n1'];
        $n2=$_POST['n2'];

        function sum($num1,$num2){
            
        return $num1 + $num2;
        }
         $add = sum($n1,$n2);

        echo "the answer is:" .$add;       
         
       
    }
    
    ?>
</body>

</html>