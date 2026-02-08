<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php'?>
    <!-- include_once 'header.php'
         require 'header.php'
         require_once 'header.php' -->

    <form action="calc.php" method="GET"> 
        <input type="number" name="a">
        <input type="number" name="b">
        <input type="text">
        <button type="submit">Отправить</button>
    </form>
</body>
</html>