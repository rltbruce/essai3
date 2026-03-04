<?php

/**
 * Merge plusieurs images en une seule
 * @param array $image_paths contient les chemins des fichiers images à merger
 * @param bool $pseudo_context sert à definir si la fonction est utilisé dans le contexte de la pseudonymisation
 */
function mergeImages(array $image_paths, bool $pseudo_context = true): string {
    if(empty($image_paths)){
        throw new Exception("image_paths ne peut pas être vide.");
    }
    
    $merged_heigth = 0;
    $max_width = 0;
    $image_resources = [];
    
    foreach ($image_paths as $img) {
        $im = imagecreatefromjpeg($img);
        $image_resources[] = $im;
        $merged_heigth += imagesy($im);
        $max_width = max($max_width, imagesx($im));
    }

    // Creer une image blanche
    $merged_image = imagecreatetruecolor($max_width, $merged_heigth);

    // fusionner les images
    $y_offset = 0;
    foreach ($image_resources as $im) {
        imagecopy($merged_image, $im, 0, $y_offset, 0, 0, imagesx($im), imagesy($im));
        $y_offset += imagesy($im);
    }

    // sauvegarder l'image fusionnée
    $original_filename = pathinfo($image_paths[0], PATHINFO_FILENAME);
    // On enlève le suffixe qui sert à compter les images séparées si on est en pseudo.
    // Prendre en compte que le suffixe pourrait bien être de 2 chiffres si les images à combiner sont au nombre de 10 ou plus.
    // ex: image0.jpg, image1.jpg, image10.jpg; On enlève 0, 1 et 10.
    $suffix_length = count($image_paths) > 9 ? 2 : 1;
    $original_filename = $pseudo_context ? 
        substr($original_filename, 0, strlen($original_filename)-$suffix_length) 
        : $original_filename;
    $extension = pathinfo($image_paths[0], PATHINFO_EXTENSION);
    $destination_dir = pathinfo($image_paths[0], PATHINFO_DIRNAME);  
    $destination_path = $destination_dir . DIRECTORY_SEPARATOR . $original_filename . '_merged.' . $extension;
    imagejpeg($merged_image, $destination_path);
    imagedestroy($merged_image);   

    foreach ($image_resources as $key => $im) {
        imagedestroy($im);
        // supprimer les images originales
        if(file_exists($image_paths[$key])) {
            unlink($image_paths[$key]);
        }
    }

    return $destination_path;
}