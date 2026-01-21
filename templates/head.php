<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8" />
		<meta name="viewport" content="width=device-width, initial-scale=1.0" />
        <title>Lepidoptera Taxon Names Database</title>
        <link rel="stylesheet" href="./css/main.css">
        <link rel="shortcut icon" href="./favicon/favicon.ico" type="image/x-icon">
        <link rel="apple-touch-icon" sizes="114x114" href="./favicon/apple-icon-114x114.png">
        <link rel="icon" type="image/png" sizes="192x192" href="./favicon/android-icon-192x192.png">
        <link rel="icon" type="image/png" sizes="32x32" href="./favicon/favicon-32x32.png">
        <link rel="icon" type="image/png" sizes="96x96" href="./favicon/favicon-96x96.png">
	</head>

    <?php $className = '';
    if (isset($_COOKIE['theme']) && $_COOKIE['theme'] == 'dark'){
        $className .= 'dark';
    }?>
	<body class="<?= $className ?>">
	<!-- <body class="dark"> -->