param(
  [Parameter(Mandatory = $true)][string]$Source,
  [Parameter(Mandatory = $true)][string]$BackupDir
)

$ErrorActionPreference = 'Stop'
if (-not (Test-Path -LiteralPath $Source -PathType Container)) {
  throw "Source directory not found: $Source"
}

New-Item -ItemType Directory -Path $BackupDir -Force | Out-Null
$stamp = (Get-Date).ToUniversalTime().ToString('yyyyMMddTHHmmssZ')
$Source = (Resolve-Path -LiteralPath $Source).Path.TrimEnd('\')
$BackupDir = (Resolve-Path -LiteralPath $BackupDir).Path.TrimEnd('\')
if (($BackupDir + '\').StartsWith($Source + '\', [StringComparison]::OrdinalIgnoreCase)) {
  throw 'Backup destination must be outside the source web root.'
}
$archive = Join-Path $BackupDir "etaxadv-files-$stamp.tar.gz"
$checksum = Join-Path $BackupDir "etaxadv-files-$stamp.sha256"

if (Test-Path -LiteralPath $archive) { throw 'Archive already exists.' }
tar.exe -czf $archive --exclude './.git' -C $Source .
if ($LASTEXITCODE -ne 0) { throw 'File backup failed.' }
$hash = (Get-FileHash -LiteralPath $archive -Algorithm SHA256).Hash
Set-Content -LiteralPath $checksum -Value "$hash  $(Split-Path -Leaf $archive)" -Encoding ascii

Write-Output "Archive: $archive"
Write-Output "SHA256:  $hash"
