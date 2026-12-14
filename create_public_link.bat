@echo off
title PTUT Library - Create Public Shareable Link
echo =====================================================================
echo  Punjab Tianjin University of Technology (PTUT)
echo  Library Management System - Public Shareable Link Generator
echo =====================================================================
echo.
echo 1. Starting local server in background (if not already running)...
start /B node server.js

echo.
echo 2. Generating a secure public tunnel link using LocalTunnel...
echo    (Anyone on the internet will be able to open your library website!)
echo.
npx -y localtunnel --port 8080
pause
