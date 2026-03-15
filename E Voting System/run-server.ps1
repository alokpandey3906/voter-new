# Run the built-in PHP server for the E Voting System
# Usage: Open PowerShell in this folder and run: .\run-server.ps1

$port = 8000
$host = '127.0.0.1'
$root = (Get-Location).Path

Write-Host "Starting PHP built-in server at http://$host:$port/" -ForegroundColor Green

# Start the server
php -S $host:$port -t $root
