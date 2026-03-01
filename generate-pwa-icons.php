<?php
/**
 * Générateur d'icônes PWA pour StockOS
 * Exécuter: php generate-pwa-icons.php
 */

$sizes = [72, 96, 128, 144, 152, 192, 384, 512];
$outputDir = __DIR__ . '/public/icons/';

// Créer le dossier s'il n'existe pas
if (!is_dir($outputDir)) {
    mkdir($outputDir, 0755, true);
}

foreach ($sizes as $size) {
    // Créer une image
    $image = imagecreatetruecolor($size, $size);
    
    // Couleur de fond bleu (#2563eb)
    $blue = imagecolorallocate($image, 37, 99, 235);
    $white = imagecolorallocate($image, 255, 255, 255);
    
    // Remplir le fond
    imagefilledrectangle($image, 0, 0, $size, $size, $blue);
    
    // Ajouter la lettre S
    $fontSize = $size * 0.6;
    $fontFile = null;
    
    // Essayer de trouver une police système
    $possibleFonts = [
        'C:/Windows/Fonts/arial.ttf',
        'C:/Windows/Fonts/arialbd.ttf',
        '/usr/share/fonts/truetype/dejavu/DejaVuSans-Bold.ttf',
        '/System/Library/Fonts/Helvetica.ttc'
    ];
    
    foreach ($possibleFonts as $font) {
        if (file_exists($font)) {
            $fontFile = $font;
            break;
        }
    }
    
    if ($fontFile) {
        // Utiliser TrueType font
        $bbox = imagettfbbox($fontSize, 0, $fontFile, 'S');
        $x = ($size - ($bbox[2] - $bbox[0])) / 2 - $bbox[0];
        $y = ($size - ($bbox[7] - $bbox[1])) / 2 - $bbox[7];
        imagettftext($image, $fontSize, 0, $x, $y, $white, $fontFile, 'S');
    } else {
        // Fallback: utiliser la police par défaut
        $fontSize = 5; // Taille de police GD (1-5)
        $text = 'S';
        $textWidth = imagefontwidth($fontSize) * strlen($text);
        $textHeight = imagefontheight($fontSize);
        $x = ($size - $textWidth) / 2;
        $y = ($size - $textHeight) / 2;
        imagestring($image, $fontSize, $x, $y, $text, $white);
    }
    
    // Sauvegarder l'image
    $filename = $outputDir . "icon-{$size}x{$size}.png";
    imagepng($image, $filename);
    imagedestroy($image);
    
    echo "✓ Icône générée: icon-{$size}x{$size}.png\n";
}

echo "\n✅ Toutes les icônes PWA ont été générées dans public/icons/\n";
