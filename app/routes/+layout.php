<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.min.css">
	<link rel="stylesheet" href="<?=SRV_ROOT;?>/css/style.css">

	<title>Document</title>
</head>
<body>
    <?php require_once APP . '/components/navigation-bar.php' ?>

    {{ slot }}

    <?php require_once APP . '/components/footer.php' ?>
</body>
</html>
