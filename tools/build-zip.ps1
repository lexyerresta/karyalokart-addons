# Builds dist/karyalokart-addons-<version>.zip with one top-level karyalokart-addons/ folder.
# Only runtime files are included; entries use forward slashes so Linux servers unzip them correctly.
$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.IO.Compression
Add-Type -AssemblyName System.IO.Compression.FileSystem

$root = Split-Path -Parent $PSScriptRoot
$main = Get-Content -Raw (Join-Path $root 'karyalokart-addons.php')
if ($main -notmatch "define\(\s*'KARYALOKART_ADDONS_VERSION',\s*'([^']+)'") { throw 'Version constant not found.' }
$version = $Matches[1]

$include = @('karyalokart-addons.php', 'uninstall.php', 'readme.txt', 'LICENSE', 'includes', 'assets', 'languages')

$dist = Join-Path $root 'dist'
New-Item -ItemType Directory -Force $dist | Out-Null
$zipPath = Join-Path $dist "karyalokart-addons-$version.zip"
if (Test-Path $zipPath) { Remove-Item $zipPath -Force }

$zip = [System.IO.Compression.ZipFile]::Open($zipPath, 'Create')
try {
    foreach ($item in $include) {
        $path = Join-Path $root $item
        if (-not (Test-Path $path)) { throw "Missing $item" }
        $files = if ((Get-Item $path).PSIsContainer) { Get-ChildItem $path -Recurse -File } else { Get-Item $path }
        foreach ($file in $files) {
            $relative = $file.FullName.Substring($root.Length).TrimStart('\', '/') -replace '\\', '/'
            $entry = "karyalokart-addons/$relative"
            [System.IO.Compression.ZipFileExtensions]::CreateEntryFromFile($zip, $file.FullName, $entry, 'Optimal') | Out-Null
        }
    }
}
finally {
    $zip.Dispose()
}

Write-Output $zipPath
