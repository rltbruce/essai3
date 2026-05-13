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
        }*/
html, body {
            margin: 0;
            padding: 0;
            width: 100%;
            height: 100%;
            overflow: hidden;
        }

        .viewer-container {
            position: relative;
            width: 100%;
            height: 100vh;
        }

        iframe.pdf-frame {
            width: 100%;
            height: 100%;
            border: none;
        }

        .pdf-overlay {
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            pointer-events: none; /* Empêche les clics sur le PDF */
        }
       
    </style>
</head>
<body>
    <div class="viewer-container">
        <iframe class="pdf-frame"
        title="Voir pdf"
        src="<?= base_url('assets/pdfjs-5.4.54-dist/web/viewer.html') ?>?file=<?=urlencode(site_url('fileFetcher.php') . '?path=' . urlencode($path) . '&token=' . $token)?>"
         width="100%"
    height="100%"
    style="border: none;"
    allowfullscreen
        >
    </iframe>
    
    </div>
</body>
</html>