<?php  
     if(isset($_GET['operation'])){
        $x =$_GET['num1'];
        $y =$_GET['num2'];
        $op =$_GET['operation'];

        if(is_numeric($x) &&  is_numeric($y)){
            switch($op){
                case 'add' :
                    $result = $x + $y ;
                    break;
                case 'sub' :
                    $result = $x - $y ;
                    break;
                case 'pro' :
                    $result = $x * $y ;
                    break;
                case 'div' :
                    $result = $x / $y ;
                    break;
            
            }
        } 
     }
     ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>calculator yar </title>
</head>
<body>
    <h2>calculator yar </h2>
    <form action="#" method="GET">
        <div>
            <label for="num1">number1</label>
            <input type="number" name="num1" id="num1"
             value="<?php echo $x ;?>">
        </div>
        <div>
            <label for="num2">number2</label>
            <input type="number" name="num2" id="num2" 
            value="<?php echo $y ; ?>">
        </div>
        <div>
            <label for="result">result</label>
            <input type="number" id="result" value="<?php echo $result ;  ?>" disabled >
        </div>

        <div>
            <input type="submit" value="add" name="operation">
            <input type="submit" value="sub" name="operation">
            <input type="submit" value="pro" name="operation">
            <input type="submit" value="div" name="operation">
        </div>
    </form>
</body>
</html>