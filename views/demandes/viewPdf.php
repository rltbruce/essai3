<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PJ</title>
    <style>
        body, html {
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

        iframe {
            display: block;
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            width: 100%;
            height: 500%;
            border: none;
        }
    </style>
</head>
<body>
    <div>
        <iframe
        title="Voir pdf"
        src="<?=site_url("fileFetcher.php") . "?path=" . urlencode($path) . "&token=" . $token?>"
        draggable="false"
        style="pointer-events: none;">
    </iframe>
    </div>
</body>
</html>