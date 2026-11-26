[CmdletBinding()]
param(
    [ValidateRange(1025, 65535)]
    [int]$Port = 3021
)

$root = Split-Path -Parent $PSScriptRoot
$php = 'C:\xampp\php\php.exe'

if (-not (Test-Path -LiteralPath $php)) {
    throw "PHP XAMPP introuvable : $php"
}

& $php -S "127.0.0.1:$Port" -t $root "$root\preview-router.php"
