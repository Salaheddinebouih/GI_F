# Script de configuration PHP pour GI Energy Backoffice
# Ce script modifie le php.ini de WAMP pour augmenter les limites

$phpIniPath = "C:\wamp64\bin\php\php8.3.14\php.ini"
$backupPath = "C:\wamp64\bin\php\php8.3.14\php.ini.backup_" + (Get-Date -Format "yyyyMMdd_HHmmss")

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Configuration PHP pour GI Energy Backoffice" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Creer un backup
Write-Host "1. Creation d'un backup..." -ForegroundColor Yellow
Copy-Item $phpIniPath $backupPath
Write-Host "   OK Backup cree: $backupPath" -ForegroundColor Green
Write-Host ""

# Lire le contenu
$content = Get-Content $phpIniPath

# Modifier les valeurs
Write-Host "2. Modification des parametres PHP..." -ForegroundColor Yellow

$modifications = @{
    'max_input_vars = 2500' = 'max_input_vars = 10000'
    'post_max_size = 8M' = 'post_max_size = 50M'
    'upload_max_filesize = 2M' = 'upload_max_filesize = 50M'
    'max_execution_time = 0' = 'max_execution_time = 300'
    'memory_limit = 128M' = 'memory_limit = 512M'
}

foreach ($old in $modifications.Keys) {
    $new = $modifications[$old]
    $escaped = [regex]::Escape($old)
    if ($content -match $escaped) {
        $content = $content -replace $escaped, $new
        Write-Host "   OK $old -> $new" -ForegroundColor Green
    }
}

# Sauvegarder
$content | Set-Content $phpIniPath -Encoding UTF8
Write-Host ""
Write-Host "3. OK Modifications enregistrees avec succes!" -ForegroundColor Green
Write-Host ""

# Afficher les nouvelles valeurs
Write-Host "Nouvelles valeurs configurees:" -ForegroundColor Cyan
Write-Host "  max_input_vars      : 10000  (etait: 2500)" -ForegroundColor White
Write-Host "  post_max_size       : 50M    (etait: 8M)" -ForegroundColor White
Write-Host "  upload_max_filesize : 50M    (etait: 2M)" -ForegroundColor White
Write-Host "  max_execution_time  : 300s   (etait: 0)" -ForegroundColor White
Write-Host "  memory_limit        : 512M   (etait: 128M)" -ForegroundColor White
Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "IMPORTANT: Redemarrez WAMP/serveur PHP" -ForegroundColor Yellow
Write-Host "========================================" -ForegroundColor Cyan
