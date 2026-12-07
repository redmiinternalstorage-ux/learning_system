$ErrorActionPreference = "SilentlyContinue"

# Read .git/config to get remote URL
$gitConfig = Get-Content "c:\xampp\htdocs\a\lj\learning_system\.git\config" -Raw -ErrorAction SilentlyContinue
Write-Host "GIT_CONFIG_START"
Write-Host $gitConfig
Write-Host "GIT_CONFIG_END"

# Also get current HEAD branch
$head = Get-Content "c:\xampp\htdocs\a\lj\learning_system\.git\HEAD" -Raw -ErrorAction SilentlyContinue
Write-Host "HEAD: $head"
