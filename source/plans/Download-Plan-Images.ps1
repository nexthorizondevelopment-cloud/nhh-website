# Downloads the shortlisted House Designers plan images listed in image-list.csv
# into source\assets\plans\<plan number>\. Files already downloaded are skipped,
# so it is safe to run again if the connection drops.
$ErrorActionPreference = 'Stop'
[Net.ServicePointManager]::SecurityProtocol = [Net.SecurityProtocolType]::Tls12
$here = Split-Path -Parent $MyInvocation.MyCommand.Path
$dest = Join-Path (Split-Path -Parent $here) 'assets\plans'
$list = Import-Csv (Join-Path $here 'image-list.csv')
$done = 0; $skipped = 0; $failed = @()
foreach ($row in $list) {
    $target = Join-Path $dest ($row.save_as -replace '/', '\')
    if (Test-Path $target) { $skipped++; continue }
    New-Item -ItemType Directory -Force -Path (Split-Path -Parent $target) | Out-Null
    try {
        Invoke-WebRequest -Uri $row.url -OutFile $target -UseBasicParsing -Headers @{ 'Referer' = 'https://www.thehousedesigners.com/' }
        $done++
        Write-Host ("{0,4}/{1}  {2}" -f ($done + $skipped), $list.Count, $row.save_as)
    } catch {
        $failed += $row.url
        Write-Host ("FAILED  {0}" -f $row.url) -ForegroundColor Yellow
    }
}
Write-Host ""
Write-Host "Downloaded $done, already there $skipped, failed $($failed.Count)."
if ($failed.Count) { $failed | Set-Content (Join-Path $here 'failed-downloads.txt'); Write-Host 'Failed addresses saved to failed-downloads.txt' }
Write-Host 'Done. You can close this window.'
