@echo off
echo ========================================
echo  Pushing Ice Cream Shop Code to GitHub
echo ========================================
echo.

cd /d "%~dp0"

echo Step 1: Checking if Git is installed...
where git >nul 2>&1
if %errorlevel% neq 0 (
    echo ERROR: Git is not installed!
    echo Please install Git from: https://git-scm.com/download/win
    echo After installation, run this script again.
    pause
    exit /b 1
)
echo Git found!
echo.

echo Step 2: Initializing Git repository...
if not exist ".git" (
    git init
    echo Repository initialized.
) else (
    echo Repository already exists.
)
echo.

echo Step 3: Adding all files to Git...
git add .
echo All files added.
echo.

echo Step 4: Creating initial commit...
git commit -m "Initial commit - Complete ice cream shop website"
echo Commit created.
echo.

echo Step 5: Setting main branch...
git branch -M main
echo Branch set to main.
echo.

echo Step 6: Adding remote repository...
git remote remove origin 2>nul
git remote add origin https://github.com/rudanihit/Ice-Cream-Delights.git
echo Remote repository added.
echo.

echo Step 7: Pushing to GitHub...
git push -u origin main --force
echo.

echo ========================================
echo  SUCCESS! All files pushed to GitHub
echo ========================================
echo.
echo Repository URL: https://github.com/rudanihit/Ice-Cream-Delights
echo.
pause
