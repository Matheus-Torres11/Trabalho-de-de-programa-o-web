@echo off
setlocal
chcp 65001 >nul
cd /d "%~dp0"
set "FOLIO_PHP=C:\xampp\php\php.exe"
if not exist "%FOLIO_PHP%" set "FOLIO_PHP=php"
"%FOLIO_PHP%" -v >nul 2>&1
if errorlevel 1 (
  echo PHP nao encontrado. Ajuste FOLIO_PHP neste arquivo para o php.exe do seu XAMPP.
  pause
  exit /b 1
)
if exist "config\local.php" goto servir
echo Inicie o modulo MySQL no Painel do XAMPP antes de continuar.
"%FOLIO_PHP%" "bin\instalar.php" --exemplos
if errorlevel 1 (
  pause
  exit /b 1
)
echo Anote o usuario e a senha do painel antes de prosseguir.
pause
:servir
echo Abra http://127.0.0.1:8088 no navegador. Mantenha esta janela aberta.
echo Para encerrar o servidor pressione Ctrl+C.
"%FOLIO_PHP%" -S 127.0.0.1:8088 -t public
if errorlevel 1 pause
