<?php
    // $_GET:
    // $_POST;

    require_once 'function.php';
    $result = calc($_GET['a'], $_GET['b']);

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php include 'header.php' ?>
    <h1>Итого: <?= $result ?></h1>
</body>
</html>
