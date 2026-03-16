# Script de configuration PHP pour Laragon - SALAH Project
# Ce script modifie le php.ini de Laragon pour augmenter les limites

# Detecter la version de PHP dans Laragon
$laraconBinPath = "C:\laragon\bin\php"
if (-Not (Test-Path $laraconBinPath)) {
    Write-Host "ERREUR: Laragon n'est pas installe au chemin par defaut" -ForegroundColor Red
    Write-Host "Chemin attendu: C:\laragon\bin\php" -ForegroundColor Red
    exit 1
}

# Trouver la version de PHP
$phpVersions = @(Get-ChildItem -Path $laraconBinPath -Directory | Where-Object {$_.Name -match '^php'})

if ($phpVersions.Count -eq 0) {
    Write-Host "ERREUR: Aucune installation PHP trouvee dans Laragon" -ForegroundColor Red
    exit 1
}

# Utiliser la derniere version (ou la plus recente)
$phpVersion = $phpVersions | Sort-Object -Property Name -Descending | Select-Object -First 1
$phpIniPath = "$($phpVersion.FullName)\php.ini"

if (-Not (Test-Path $phpIniPath)) {
    Write-Host "ERREUR: php.ini non trouvee a $phpIniPath" -ForegroundColor Red
    exit 1
}

$backupPath = $phpIniPath + ".backup_" + (Get-Date -Format "yyyyMMdd_HHmmss")

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Configuration PHP pour Laragon" -ForegroundColor Cyan
Write-Host "Projet: SALAH Backoffice" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "PHP detecte: $($phpVersion.Name)" -ForegroundColor Yellow
Write-Host "Fichier: $phpIniPath" -ForegroundColor Yellow
Write-Host ""

# Creer un backup
Write-Host "1. Creation d'un backup..." -ForegroundColor Yellow
Copy-Item $phpIniPath $backupPath
Write-Host "   OK Backup cree: $backupPath" -ForegroundColor Green
Write-Host ""

# Lire le contenu
$content = Get-Content $phpIniPath -Raw

# Definitions des modifications
Write-Host "2. Modification des parametres PHP..." -ForegroundColor Yellow

$modifications = @{
    'max_execution_time\s*=\s*[0-9]+' = 'max_execution_time = 300'
    'memory_limit\s*=\s*[0-9]+M' = 'memory_limit = 512M'
    'post_max_size\s*=\s*[0-9]+M' = 'post_max_size = 50M'
    'upload_max_filesize\s*=\s*[0-9]+M' = 'upload_max_filesize = 50M'
    'max_input_vars\s*=\s*[0-9]+' = 'max_input_vars = 10000'
}

foreach ($pattern in $modifications.Keys) {
    $new = $modifications[$pattern]
    if ($content -match $pattern) {
        $content = $content -replace $pattern, $new
        Write-Host "   OK [$pattern] -> [$new]" -ForegroundColor Green
    } else {
        Write-Host "   *** $pattern non trouvee (peut etre deja configuree)" -ForegroundColor Yellow
    }
}

# Sauvegarder
$content | Set-Content $phpIniPath -Encoding UTF8
Write-Host ""
Write-Host "3. OK Modifications enregistrees avec succes!" -ForegroundColor Green
Write-Host ""

# Afficher les nouvelles valeurs
Write-Host "Nouvelles valeurs configurees:" -ForegroundColor Cyan
Write-Host "  max_execution_time : 300s" -ForegroundColor White
Write-Host "  memory_limit       : 512M" -ForegroundColor White
Write-Host "  post_max_size      : 50M" -ForegroundColor White
Write-Host "  upload_max_filesize: 50M" -ForegroundColor White
Write-Host "  max_input_vars     : 10000" -ForegroundColor White
Write-Host ""

Write-Host "========================================" -ForegroundColor Green
Write-Host "Configuration terminee! Redemarrez Laragon." -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Green
