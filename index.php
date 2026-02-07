<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>
        <?php echo "Привет PHP" ?>
    <h1>
    <p>
        <?php echo 2 * 2 + 2 - 5 ?>
    </p>    
    <p>
        <?php
            if (false) {
            echo 'Hey';
            echo 'PHP';
            } else {
                echo 'Bye';
            }

            $user = 'John';
            echo $user;


            
        ?>
    </p>
</body>
</html>