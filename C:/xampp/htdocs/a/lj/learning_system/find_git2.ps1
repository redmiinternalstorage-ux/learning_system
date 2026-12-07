$ErrorActionPreference = "SilentlyContinue"

# Check VS Code bundled git
$vscodeGit = "C:\Users\shreeji\AppData\Local\Programs\Microsoft VS Code\resources\app\extensions\git\dist"
Write-Host "VS Code git ext: $(Test-Path $vscodeGit)"

# Search AppData
$found = Get-ChildItem -Path "C:\Users\shreeji" -Filter "git.exe" -Recurse -ErrorAction SilentlyContinue -Depth 8 | Select-Object -First 5
foreach ($f in $found) { Write-Host "FOUND: $($f.FullName)" }

# Check scoop
$scoop = "C:\Users\shreeji\scoop\shims\git.exe"
Write-Host "Scoop git: $(Test-Path $scoop) => $scoop"

# Check winget installed location
$winget1 = "C:\Users\shreeji\AppData\Local\Microsoft\WinGet\Packages"
if (Test-Path $winget1) {
    $wg = Get-ChildItem -Path $winget1 -Filter "git.exe" -Recurse -Depth 6 -ErrorAction SilentlyContinue | Select-Object -First 3
    foreach ($f in $wg) { Write-Host "WINGET FOUND: $($f.FullName)" }
}

# Check C:\ root level folders for git
$cFolders = Get-ChildItem "C:\" -Directory -ErrorAction SilentlyContinue | Where-Object { $_.Name -match "git|Git|GIT" }
foreach ($f in $cFolders) { Write-Host "C:\ folder: $($f.FullName)" }

Write-Host "DONE"
