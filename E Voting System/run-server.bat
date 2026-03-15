@echo off
REM Run this file from the project root to start the PHP built-in server.
REM Usage: double-click or run from command prompt.

set PORT=8000
set HOST=127.0.0.1

echo Starting PHP built-in server at http://%HOST%:%PORT%/
php -S %HOST%:%PORT% -t "%~dp0"
