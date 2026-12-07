$ErrorActionPreference = "Continue"

# Find git
$gitPaths = @(
    "C:\Program Files\Git\cmd\git.exe",
    "C:\Program Files\Git\bin\git.exe",
    "C:\Program Files (x86)\Git\cmd\git.exe",
    "C:\Users\shreeji\AppData\Local\Programs\Git\cmd\git.exe"
)

$git = $null
foreach ($p in $gitPaths) {
    if (Test-Path $p) { $git = $p; break }
}

if (-not $git) {
    Write-Host "ERROR: git not found at any known path."
    exit 1
}

Write-Host "Found git: $git"
Set-Location "c:\xampp\htdocs\a\lj\learning_system"

& $git status
& $git add -A
& $git commit -m "feat: Good morning/evening greeting IST, LC logo in loader + certificate, real dev signatures, navbar brand animation, activity-based notifications with blue tick, 5 new user features (streak, goal, badges, share, notes)"
& $git push
