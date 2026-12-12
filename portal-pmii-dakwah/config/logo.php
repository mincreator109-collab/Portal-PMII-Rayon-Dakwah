<?php
function getRayonLogoPath($prefix = '') {
    $candidates = [
        'assets/img/logo-rayon.jpg',
        'assets/img/logo-rayon.jpeg',
        'assets/img/logo-rayon.png',
        'assets/img/logo-rayon.webp',
        'assets/img/logo.jpg',
        'assets/img/logo.jpeg',
        'assets/img/logo.png',
        'assets/img/logo.webp'
    ];
    foreach ($candidates as $rel) {
        if (file_exists($prefix . $rel)) {
            return $prefix . $rel;
        }
    }
    return null;
}
?>
