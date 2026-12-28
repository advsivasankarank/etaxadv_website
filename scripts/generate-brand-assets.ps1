# Generate missing brand assets from the approved logo and brand palette.
# Monogram files are neutral branded placeholders pending management-supplied photographs.
Add-Type -AssemblyName System.Drawing

$root = Split-Path -Parent $PSScriptRoot
$logoPath = Join-Path $root 'assets/img/logo.png'
$imgDir = Join-Path $root 'assets/img'
$logo = [System.Drawing.Image]::FromFile($logoPath)

function New-Canvas($w, $h, $color) {
  $bmp = New-Object System.Drawing.Bitmap($w, $h, [System.Drawing.Imaging.PixelFormat]::Format32bppArgb)
  $g = [System.Drawing.Graphics]::FromImage($bmp)
  $g.Clear($color)
  $g.SmoothingMode = [System.Drawing.Drawing2D.SmoothingMode]::HighQuality
  $g.InterpolationMode = [System.Drawing.Drawing2D.InterpolationMode]::HighQualityBicubic
  return @{ Bitmap = $bmp; Graphics = $g }
}

function Save-Jpeg($bmp, $path) {
  $codec = [System.Drawing.Imaging.ImageCodecInfo]::GetImageEncoders() | Where-Object { $_.MimeType -eq 'image/jpeg' }
  $params = New-Object System.Drawing.Imaging.EncoderParameters(1)
  $params.Param[0] = New-Object System.Drawing.Imaging.EncoderParameter([System.Drawing.Imaging.Encoder]::Quality, 88L)
  $bmp.Save($path, $codec, $params)
}

$teal = [System.Drawing.Color]::FromArgb(0, 77, 77)
$white = [System.Drawing.Color]::White
$gold = [System.Drawing.Color]::FromArgb(204, 107, 28)
$fontFamily = New-Object System.Drawing.FontFamily('Segoe UI')

# 1. apple-touch-icon.png (180x180)
$c = New-Canvas 180 180 $white
$size = 132
$c.Graphics.DrawImage($logo, 24, 24, $size, $size)
$c.Bitmap.Save((Join-Path $root 'apple-touch-icon.png'), [System.Drawing.Imaging.ImageFormat]::Png)
$c.Graphics.Dispose(); $c.Bitmap.Dispose()

# 2. favicon.ico (32x32)
$c = New-Canvas 32 32 $white
$c.Graphics.DrawImage($logo, 3, 3, 26, 26)
$icon = [System.Drawing.Icon]::FromHandle($c.Bitmap.GetHicon())
$iconStream = [System.IO.File]::Create((Join-Path $root 'favicon.ico'))
$icon.Save($iconStream)
$iconStream.Dispose(); $icon.Dispose(); $c.Graphics.Dispose(); $c.Bitmap.Dispose()

# 3. assets/img/og-image.jpg (1200x630)
$c = New-Canvas 1200 630 $teal
$accent = New-Object System.Drawing.SolidBrush($gold)
$c.Graphics.FillRectangle($accent, 0, 0, 1200, 10)
$c.Graphics.DrawImage($logo, 90, 180, 270, 258)
$titleFont = New-Object System.Drawing.Font($fontFamily, 44, [System.Drawing.FontStyle]::Bold)
$subFont = New-Object System.Drawing.Font($fontFamily, 24, [System.Drawing.FontStyle]::Regular)
$c.Graphics.DrawString('E Tax Advisors', $titleFont, [System.Drawing.Brushes]::White, 430, 230)
$c.Graphics.DrawString('Private Limited', $titleFont, [System.Drawing.Brushes]::White, 430, 290)
$c.Graphics.DrawString('Integrated Tax, Legal, Compliance & Advisory', $subFont, [System.Drawing.Brushes]::White, 430, 375)
Save-Jpeg $c.Bitmap (Join-Path $imgDir 'og-image.jpg')
$c.Graphics.Dispose(); $c.Bitmap.Dispose()

# 4 & 5. Neutral branded monogram placeholders for team portraits
function Save-Monogram($initials, $filename) {
  $c = New-Canvas 420 480 $teal
  $border = New-Object System.Drawing.Pen($gold, 10)
  $c.Graphics.DrawRectangle($border, 18, 18, 384, 444)
  $monoFont = New-Object System.Drawing.Font($fontFamily, 96, [System.Drawing.FontStyle]::Bold)
  $sf = New-Object System.Drawing.StringFormat
  $sf.Alignment = [System.Drawing.StringAlignment]::Center
  $sf.LineAlignment = [System.Drawing.StringAlignment]::Center
  $rect = New-Object System.Drawing.RectangleF(18, 80, 384, 280)
  $c.Graphics.DrawString($initials, $monoFont, [System.Drawing.Brushes]::White, $rect, $sf)
  $smallFont = New-Object System.Drawing.Font($fontFamily, 16, [System.Drawing.FontStyle]::Regular)
  $rect2 = New-Object System.Drawing.RectangleF(18, 380, 384, 60)
  $c.Graphics.DrawString('E TAX ADVISORS PRIVATE LIMITED', $smallFont, [System.Drawing.Brushes]::White, $rect2, $sf)
  Save-Jpeg $c.Bitmap (Join-Path $imgDir $filename)
  $c.Graphics.Dispose(); $c.Bitmap.Dispose()
}

Save-Monogram 'KS' 'ks-monogram.jpg'
Save-Monogram 'SM' 'sm-monogram.jpg'
$logo.Dispose()
Write-Output 'Generated favicon.ico, apple-touch-icon.png, og-image.jpg, and neutral team monograms.'
