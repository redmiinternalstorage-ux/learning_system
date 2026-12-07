$ErrorActionPreference = "SilentlyContinue"

# Search common locations
$searchPaths = @(
    "C:\Program Files",
    "C:\Program Files (x86)",
    "C:\Users\shreeji\AppData\Local",
    "C:\Users\shreeji\AppData\Roaming",
    "C:\tools",
    "C:\Git",
    "D:\Git",
    "D:\Program Files\Git"
)

Write-Host "Searching for git.exe..."
foreach ($base in $searchPaths) {
    if (Test-Path $base) {
        $found = Get-ChildItem -Path $base -Filter "git.exe" -Recurse -ErrorAction SilentlyContinue -Depth 5
        foreach ($f in $found) {
            Write-Host "FOUND: $($f.FullName)"
        }
    }
}

# Also check PATH entries
Write-Host "`nPATH entries:"
$env:PATH -split ";" | ForEach-Object { Write-Host "  $_" }
