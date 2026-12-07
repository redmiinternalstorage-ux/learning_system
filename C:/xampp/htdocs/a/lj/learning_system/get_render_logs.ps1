# Fetch Render deploy + runtime logs via Render API v1
# Get API key from https://dashboard.render.com/u/settings

param(
    [string]$ApiKey = ""
)

if (-not $ApiKey) {
    Write-Host "Usage: .\get_render_logs.ps1 -ApiKey rnd_XXXX"
    Write-Host ""
    Write-Host "Get your API key from: https://dashboard.render.com/u/settings"
    exit 1
}

$headers = @{
    Authorization = "Bearer $ApiKey"
    Accept        = "application/json"
}

# Step 1: list services
Write-Host "=== SERVICES ==="
$services = Invoke-RestMethod -Uri "https://api.render.com/v1/services?limit=20" -Headers $headers
foreach ($s in $services.service) {
    Write-Host "$($s.id) | $($s.name) | $($s.type) | $($s.suspended)"
}

# Step 2: get the web service (learning-system)
$svc = $services.service | Where-Object { $_.name -like "*learning*" } | Select-Object -First 1
if (-not $svc) { $svc = $services.service | Select-Object -First 1 }
Write-Host ""
Write-Host "=== USING SERVICE: $($svc.id) - $($svc.name) ==="

# Step 3: get latest deploy
$deploys = Invoke-RestMethod -Uri "https://api.render.com/v1/services/$($svc.id)/deploys?limit=5" -Headers $headers
Write-Host ""
Write-Host "=== RECENT DEPLOYS ==="
foreach ($d in $deploys.deploy) {
    Write-Host "$($d.id) | $($d.status) | $($d.createdAt)"
}

$latestDeploy = $deploys.deploy | Select-Object -First 1
Write-Host ""
Write-Host "=== LATEST DEPLOY LOGS: $($latestDeploy.id) ==="
try {
    $logs = Invoke-RestMethod -Uri "https://api.render.com/v1/services/$($svc.id)/deploys/$($latestDeploy.id)/logs" -Headers $headers
    $logs | ConvertTo-Json -Depth 5
} catch {
    Write-Host "Deploy logs error: $_"
}
