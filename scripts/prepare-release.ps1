[CmdletBinding()]
param([Parameter(Mandatory=$true)][string]$Destination)
$ErrorActionPreference = 'Stop'
$root = (Resolve-Path (Join-Path $PSScriptRoot '..')).Path
$dest = [IO.Path]::GetFullPath($Destination)
if ($dest.StartsWith($root + '\',[StringComparison]::OrdinalIgnoreCase) -or $dest -eq $root -or (Test-Path -LiteralPath $dest)) { throw 'Choose a new destination outside the repository.' }
$php = 'C:\xampp\php\php.exe'
if (!(Test-Path -LiteralPath $php)) { throw 'PHP XAMPP missing' }
Push-Location $root
try {
    $dirty = git status --porcelain --untracked-files=no
    if ($LASTEXITCODE -ne 0 -or $dirty) { throw 'Tracked files must be clean before packaging.' }
    $tracked = git ls-files
    if ($LASTEXITCODE -ne 0) { throw 'git ls-files failed' }
    $rootFiles = @('404.php','about-me.php','assets.php','batinacedric.php','contact.php','contact_handler.php','creation.php','creations.php','index.php','language-router.php','library.php','method.php','partners.php','presse.php','privacy.php','realisations.php','resources.php','services.php','sitemap.php','studio.php','technologies.php','robots.txt','site.webmanifest','logo_share.png','cv-recto-verso.pdf','cv-en.pdf','VERSION')
    $public = @($tracked | Where-Object { $_ -in $rootFiles -or $_ -match '^(css|images|includes|locales|data|legal)/' -or $_ -eq 'scripts/nx-clock.js' } | Where-Object { $_ -notmatch '(^|/)\.|\.(sql|log|docx|zip|bak|ps1)$' })
    foreach ($f in $public) {
        if ($f.EndsWith('.php')) {
            & $php -l (Join-Path $root $f) | Out-Null
            if ($LASTEXITCODE -ne 0) { throw "PHP lint failed: $f" }
        }
    }
    New-Item -ItemType Directory -Path $dest | Out-Null
    foreach ($f in $public) {
        $target = Join-Path $dest $f
        New-Item -ItemType Directory -Path (Split-Path -Parent $target) -Force | Out-Null
        Copy-Item -LiteralPath (Join-Path $root $f) -Destination $target
    }
    Copy-Item -LiteralPath (Join-Path $root '.htaccess.production') -Destination (Join-Path $dest '.htaccess')
    Write-Host "Prepared $($public.Count + 1) files at $dest; SHA $(git rev-parse HEAD). No upload performed."
} finally { Pop-Location }
