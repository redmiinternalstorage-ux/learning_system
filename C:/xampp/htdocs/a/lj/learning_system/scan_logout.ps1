$files = @(
    "c:\xampp\htdocs\a\lj\learning_system\resources\views\staff\dashboard.blade.php",
    "c:\xampp\htdocs\a\lj\learning_system\resources\views\finance\dashboard.blade.php"
)
foreach ($f in $files) {
    $lines = Get-Content $f
    $n = 0
    foreach ($line in $lines) {
        $n++
        if ($line -match "admin\.logout|staff\.logout|finance\.logout|panel-select|admin\.panel-select") {
            Write-Host "$(Split-Path $f -Leaf):$n : $($line.Trim())"
        }
    }
}
