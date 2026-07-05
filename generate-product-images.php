<?php

// Generate placeholder product images
$uploadDir = __DIR__ . '/../../public/uploads/products/';

// Create directory if it doesn't exist
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

$products = [
    'electronics-headphones.jpg' => ['#FF6B6B', 'Headphones'],
    'electronics-charger.jpg' => ['#4ECDC4', 'Charger'],
    'electronics-lamp.jpg' => ['#FFD93D', 'Lamp'],
    'fashion-watch.jpg' => ['#6BCB77', 'Watch'],
    'fashion-tshirt.jpg' => ['#4D96FF', 'T-Shirt'],
    'kitchen-cookware.jpg' => ['#FF9FF3', 'Cookware'],
    'kitchen-scale.jpg' => ['#54A0FF', 'Scale'],
    'books-programming.jpg' => ['#FF6348', 'Programming'],
    'books-business.jpg' => ['#A29BFE', 'Business'],
    'sports-yogamat.jpg' => ['#81ECEC', 'Yoga Mat'],
    'sports-dumbbells.jpg' => ['#FD79A8', 'Dumbbells'],
    'sports-bottle.jpg' => ['#FDCB6E', 'Bottle'],
];

foreach ($products as $filename => $data) {
    $filepath = $uploadDir . $filename;
    
    // Skip if file already exists
    if (file_exists($filepath)) {
        echo "✓ $filename already exists\n";
        continue;
    }

    // Create image
    $image = imagecreatetruecolor(400, 400);
    
    // Parse color
    $color = $data[0];
    $r = hexdec(substr($color, 1, 2));
    $g = hexdec(substr($color, 3, 2));
    $b = hexdec(substr($color, 5, 2));
    
    $bgColor = imagecolorallocate($image, $r, $g, $b);
    $textColor = imagecolorallocate($image, 255, 255, 255);
    
    // Fill background
    imagefill($image, 0, 0, $bgColor);
    
    // Add text
    $text = $data[1];
    $fontSize = 5;
    $textBox = imagettfbbox($fontSize, 0, __DIR__ . '/../../public/fonts/arial.ttf', $text);
    $textWidth = $textBox[2] - $textBox[0];
    $textHeight = $textBox[1] - $textBox[7];
    
    $x = (400 - $textWidth) / 2;
    $y = (400 - $textHeight) / 2;
    
    imagestring($image, $fontSize, $x, $y, $text, $textColor);
    
    // Save image
    imagejpeg($image, $filepath, 90);
    imagedestroy($image);
    
    echo "✓ Created $filename\n";
}

echo "\nAll product images generated successfully!\n";
