[System.Reflection.Assembly]::LoadWithPartialName("System.Drawing") | Out-Null

$uploadDir = "c:\Users\ADMIN\karni\public\uploads\products\"
if (-not (Test-Path $uploadDir)) {
    New-Item -ItemType Directory -Path $uploadDir -Force | Out-Null
}

$products = @(
    @("electronics-headphones.jpg", "#FF6B6B", "Headphones"),
    @("electronics-charger.jpg", "#4ECDC4", "Charger"),
    @("electronics-lamp.jpg", "#FFD93D", "Lamp"),
    @("fashion-watch.jpg", "#6BCB77", "Watch"),
    @("fashion-tshirt.jpg", "#4D96FF", "T-Shirt"),
    @("kitchen-cookware.jpg", "#FF9FF3", "Cookware"),
    @("kitchen-scale.jpg", "#54A0FF", "Scale"),
    @("books-programming.jpg", "#FF6348", "Programming"),
    @("books-business.jpg", "#A29BFE", "Business"),
    @("sports-yogamat.jpg", "#81ECEC", "Yoga Mat"),
    @("sports-dumbbells.jpg", "#FD79A8", "Dumbbells"),
    @("sports-bottle.jpg", "#FDCB6E", "Bottle")
)

foreach ($product in $products) {
    $filename = $product[0]
    $hexColor = $product[1]
    $text = $product[2]
    $filepath = Join-Path $uploadDir $filename
    
    if (Test-Path $filepath) {
        Write-Host "✓ $filename already exists"
        continue
    }

    $bitmap = New-Object System.Drawing.Bitmap(400, 400)
    $graphics = [System.Drawing.Graphics]::FromImage($bitmap)
    
    $r = [Convert]::ToInt32($hexColor.Substring(1, 2), 16)
    $g = [Convert]::ToInt32($hexColor.Substring(3, 2), 16)
    $b = [Convert]::ToInt32($hexColor.Substring(5, 2), 16)
    $bgColor = New-Object System.Drawing.Color($r, $g, $b)
    $textColor = [System.Drawing.Color]::White
    
    $graphics.FillRectangle([System.Drawing.SolidBrush]::new($bgColor), 0, 0, 400, 400)
    
    $font = New-Object System.Drawing.Font("Arial", 24, [System.Drawing.FontStyle]::Bold)
    $textBrush = New-Object System.Drawing.SolidBrush($textColor)
    $stringFormat = New-Object System.Drawing.StringFormat
    $stringFormat.Alignment = [System.Drawing.StringAlignment]::Center
    $stringFormat.LineAlignment = [System.Drawing.StringAlignment]::Center
    $graphics.DrawString($text, $font, $textBrush, (New-Object System.Drawing.Rectangle(0, 0, 400, 400)), $stringFormat)
    
    $bitmap.Save($filepath, [System.Drawing.Imaging.ImageFormat]::Jpeg)
    
    $graphics.Dispose()
    $bitmap.Dispose()
    $font.Dispose()
    $textBrush.Dispose()
    
    Write-Host "✓ Created $filename"
}

Write-Host "`nAll product images generated successfully!"
