<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PJ</title>
    <style>
        /*body, html {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
        }
        
        div {
            position: relative;
            width: 100%;
            height: 100%;
        }

        img {
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            margin: 0 auto;
            width: 90%;
            border: none;
        }*/
     html, body {
      margin: 0;
      padding: 0;
      height: 100%;
      width: 100%;
      overflow: auto;
    }

    body {
      display: grid;
      place-items: center; /* centre horizontalement ET verticalement */
    }

    .container {
      display: inline-block;
    }

    img {
      display: block;
      border: none;
      max-width: none;
      max-height: none;
      image-rendering: auto;
    }

    </style>
</head>
<body>
    <div class="container">
        <img
            src="<?=site_url("fileFetcher.php") . "?path=" . urlencode($path) . "&token=" . $token?>"
            oncontextmenu="return false;"
            alt="Voir image"
            <?= $define_heigth ? "height=100%" : "" ?>
        >
    </div>
</body>
</html>