@echo off
echo ========================================
echo   KARIRAI AI Service
echo ========================================
echo.
echo Starting AI service...
echo Server will run at: http://127.0.0.1:5000
echo Press CTRL+C to stop
echo.

cd /d "%~dp0"
call .venv\Scripts\activate.bat
python app.py
