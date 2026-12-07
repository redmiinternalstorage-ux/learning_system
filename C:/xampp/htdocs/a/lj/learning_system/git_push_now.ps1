$ErrorActionPreference = "Continue"

# Try every possible git location
$gitCandidates = @(
    "C:\Program Files\Git\cmd\git.exe",
    "C:\Program Files\Git\bin\git.exe",
    "C:\Program Files (x86)\Git\cmd\git.exe",
    "C:\Users\shreeji\scoop\shims\git.exe",
    "C:\Users\shreeji\AppData\Local\Programs\Git\cmd\git.exe"
)

$git = $null
foreach ($p in $gitCandidates) {
    if (Test-Path $p) { $git = $p; break }
}

# Also try from PATH via cmd
if (-not $git) {
    $fromPath = (cmd /c "where git 2>nul")
    if ($fromPath -and (Test-Path $fromPath)) { $git = $fromPath.Trim() }
}

if (-not $git) {
    Write-Host "GIT_NOT_FOUND"
    exit 1
}

Write-Host "Using git: $git"
Set-Location "c:\xampp\htdocs\a\lj\learning_system"

& $git config --get remote.origin.url
& $git status
& $git add -A
& $git commit -m "feat: IST greeting, LC logo loader+cert, real dev signatures, navbar brand animation, activity notifications blue tick, 5 new user features (streak/goal/badges/share/notes)"
& $git push origin HEAD
