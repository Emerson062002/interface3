# Start PHP built-in server for this project
# Run this from PowerShell in the project root
$projectRoot = Split-Path -Path $MyInvocation.MyCommand.Definition -Parent
cd $projectRoot
Write-Host "Starting PHP built-in server at http://localhost:8000"
php -S localhost:8000
