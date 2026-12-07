# Fetch Render service logs via Render API
# First get the service ID, then fetch logs

$RENDER_API_KEY = $env:RENDER_API_KEY

# Try to find API key from known places
if (-not $RENDER_API_KEY) {
    # Check if there's a render API key anywhere in the project
    $envFile = Get-Content "c:\xampp\htdocs\a\lj\learning_system\.env" -ErrorAction SilentlyContinue
    $RENDER_API_KEY = ($envFile | Where-Object { $_ -match "RENDER_API_KEY" }) -replace ".*=",""
}

Write-Host "Render API Key found: $(-not [string]::IsNullOrEmpty($RENDER_API_KEY))"

# List services
$headers = @{
    Authorization = "Bearer $RENDER_API_KEY"
    "Accept" = "application/json"
}

try {
    $services = Invoke-RestMethod -Uri "https://api.render.com/v1/services?limit=10" -Headers $headers
    $services | ConvertTo-Json -Depth 5
} catch {
    Write-Host "Error: $_"
}
