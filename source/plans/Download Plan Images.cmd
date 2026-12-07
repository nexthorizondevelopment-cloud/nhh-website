@echo off
rem Double-click to download the plan images (about 380 files).
powershell -NoProfile -ExecutionPolicy Bypass -File "%~dp0Download-Plan-Images.ps1"
pause
