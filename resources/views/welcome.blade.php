
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sample laravel</title>
</head>
<body>
    <h1>Welcome to Laravel!</h1>

    <?php 
    $num1 = 10;
    $num2 = 12;
    
    
    if ($num1 > 0) {
      $sum = $num1 + $num2;
    echo $sum;
    }else{
      echo "negative";
    }
        ?>
</body >
</html>


