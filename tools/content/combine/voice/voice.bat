@echo off
chcp 65001 >nul
rem Озвучка на ПК владельца: строки из lines.txt -> wav в assets\voice\<голос>\
rem Запуск: voice.bat lines.txt [am_michael] [0.95]
set LINES=%~1
set V=%~2
if "%V%"=="" set V=am_michael
set SP=%~3
if "%SP%"=="" set SP=0.95
set PATH=D:\AI\tools\python;D:\AI\tools\python\Scripts;D:\AI\tools\node;D:\AI\tools\ffmpeg\bin;%PATH%
set HYPERFRAMES_PYTHON=D:\AI\tools\python\python.exe
set OUT=D:\AI\video\assets\voice\%V%
if not exist "%OUT%" mkdir "%OUT%"
"%HYPERFRAMES_PYTHON%" -m pip install --upgrade kokoro-onnx soundfile > "%OUT%\pip.txt" 2>&1
cd /d D:\AI\video\graphics
for /f "usebackq eol=# tokens=1* delims=|" %%a in ("%LINES%") do (
  echo %V% %%a
  call npx.cmd --no-install hyperframes tts "%%b" --voice %V% --speed %SP% --lang en-us --output "%OUT%\%%a.wav" >> "%OUT%\log.txt" 2>&1
)
echo DONE
timeout /t 10
