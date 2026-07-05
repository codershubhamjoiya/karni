[System.Reflection.Assembly]::LoadWithPartialName("System.Drawing") | Out-Null

$uploadDir = "c:\Users\ADMIN\karni\public\uploads\products\"

$products = @(
    @("fashion-watch.jpg", "#6BCB77"),
    @("fashion-tshirt.jpg", "#4D96FF"),
    @("fashion-jeans.jpg", "#FF6B6B"),
    @("fashion-bag.jpg", "#FFD93D"),
    @("fashion-shoes.jpg", "#A29BFE"),
    @("fashion-sweater.jpg", "#FD79A8"),
    @("fashion-scarf.jpg", "#81ECEC"),
    @("fashion-sunglasses.jpg", "#54A0FF")
)

foreach ($product in $products) {
    $filename = $product[0]
    $hexColor = $product[1]
    $filepath = Join-Path $uploadDir $filename
    
    $bmp = New-Object System.Drawing.Bitmap(400, 400)
    $g = [System.Drawing.Graphics]::FromImage($bmp)
    
    $r = [Convert]::ToInt32($hexColor.Substring(1, 2), 16)
    $gr = [Convert]::ToInt32($hexColor.Substring(3, 2), 16)
    $b = [Convert]::ToInt32($hexColor.Substring(5, 2), 16)
    $color = [System.Drawing.Color]::FromArgb($r, $gr, $b)
    
    $g.FillRectangle([System.Drawing.SolidBrush]::new($color), 0, 0, 400, 400)
    $bmp.Save($filepath, [System.Drawing.Imaging.ImageFormat]::Jpeg)
    
    $g.Dispose()
    $bmp.Dispose()
    
    Write-Host "Created $filename"
}

Write-Host "All fashion product images created!"
