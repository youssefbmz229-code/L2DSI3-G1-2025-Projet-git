<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="" method="post">
        nom: <input type="text" name="" id="">
        <input type="submit" value="envoyer" name="ok">
    </form>
    <?php
    if ($_SERVER['REQUEST_METHOD'] == 'post') {

        echo " modifier";
    }
    ?>
</body>

</html>