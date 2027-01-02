@echo off
setlocal
set "SI_JOKO_TABLE_INSTALLER=%~f0"
powershell.exe -NoLogo -NoProfile -Command "$p=[Environment]::GetEnvironmentVariable('SI_JOKO_TABLE_INSTALLER'); $t=[IO.File]::ReadAllText($p,[Text.Encoding]::UTF8); $m='::BEGIN_'+'POWERSHELL'; $i=$t.IndexOf($m+[char]13+[char]10); if($i -lt 0){$i=$t.IndexOf($m+[char]10)}; if($i -lt 0){throw 'Installer tidak lengkap'}; $s=$t.Substring($i+$m.Length).TrimStart([char[]]@(13,10)); & ([ScriptBlock]::Create($s))"
set "RESULT=%ERRORLEVEL%"
echo.
pause
exit /b %RESULT%
::BEGIN_POWERSHELL

$ErrorActionPreference = 'Stop'
Set-StrictMode -Version 2.0
try {
    Write-Host 'RAPIKAN KOLOM NAMA PEGAWAI SI-JOKO 2' -ForegroundColor Cyan
    Write-Host 'Nama dan gelar tampil satu baris. Data dan fitur jadwal tidak diubah.'
    $root = Split-Path -Parent ([Environment]::GetEnvironmentVariable('SI_JOKO_TABLE_INSTALLER'))
    if (-not (Test-Path -LiteralPath (Join-Path $root 'artisan') -PathType Leaf)) {
        $root = (Read-Host 'Masukkan folder utama project Laravel (folder berisi file artisan)').Trim().Trim('"')
    }
    $root = (Resolve-Path -LiteralPath $root).Path
    if (-not (Test-Path -LiteralPath (Join-Path $root 'artisan') -PathType Leaf)) {
        throw 'Folder project Laravel tidak ditemukan.'
    }
    $files = @(
        'resources\views\pegawai\portal.blade.php',
        'resources\views\pegawai\jadwal-pegawai.blade.php',
        'resources\views\admin\jadwal-pegawai.blade.php'
    )
    $css = @'
/* SI-JOKO 2: nama pegawai satu baris */
.calendar-table {
    table-layout: auto;
    width: max-content;
    min-width: 100%;
}
.calendar-table .col-nama,
.calendar-table .col-nama-body {
    width: auto;
    min-width: 170px;
    max-width: none;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
.calendar-table .nama-pegawai {
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
.calendar-table .col-no,
.calendar-table .kolom-shift,
.calendar-table thead tr:first-child th {
    white-space: nowrap;
}
.table-jadwal {
    table-layout: auto;
    width: max-content;
    min-width: 100%;
}
.table-jadwal .kolom-nama {
    width: auto;
    max-width: none;
    white-space: nowrap;
    overflow-wrap: normal;
    word-break: normal;
}
@media (max-width: 650px) {
    .calendar-table .col-nama,
    .calendar-table .col-nama-body,
    .table-jadwal .kolom-nama {
        position: static;
    }
}
/* AKHIR SI-JOKO 2: nama pegawai satu baris */
'@
    $marker = '/* SI-JOKO 2: nama pegawai satu baris */'
    $encoding = [System.Text.UTF8Encoding]::new($false, $true)
    $changes = @()
    $matched = 0
    foreach ($relative in $files) {
        $path = Join-Path $root $relative
        if (-not (Test-Path -LiteralPath $path -PathType Leaf)) { continue }
        $bytes = [IO.File]::ReadAllBytes($path)
        $text = $encoding.GetString($bytes)
        if ($text -notmatch '(?:calendar-table|table-jadwal)' -or $text -notmatch '(?i)</style\s*>') {
            Write-Warning ("Tabel jadwal tidak dikenali: " + $relative)
            continue
        }
        $matched++
        if ($text.Contains($marker)) { continue }
        $end = [regex]::Matches($text, '(?i)</style\s*>')
        $index = $end[$end.Count - 1].Index
        $newline = if ($text.Contains("`r`n")) { "`r`n" } else { "`n" }
        $style = [regex]::Replace($css, '\r?\n', $newline)
        $next = $text.Insert($index, $newline + $style + $newline)
        $changes += [pscustomobject]@{
            Path = $path
            Relative = $relative
            Original = $bytes
            Updated = $encoding.GetBytes($next)
        }
    }
    if ($matched -eq 0) { throw 'Tidak menemukan file Blade jadwal yang sesuai. Belum ada file yang diubah.' }
    if ($changes.Count -gt 0) {
        $backup = Join-Path $root ('storage\app\private\backup-jadwal-satu-baris-' + (Get-Date -Format 'yyyyMMdd-HHmmss-fff'))
        foreach ($item in $changes) {
            $dest = Join-Path $backup $item.Relative
            [IO.Directory]::CreateDirectory([IO.Path]::GetDirectoryName($dest)) | Out-Null
            [IO.File]::WriteAllBytes($dest, $item.Original)
        }
        $done = @()
        try {
            foreach ($item in $changes) {
                $done += $item
                [IO.File]::WriteAllBytes($item.Path, $item.Updated)
                Write-Host ('Diperbarui: ' + $item.Relative) -ForegroundColor Green
            }
        } catch {
            foreach ($item in $done) { [IO.File]::WriteAllBytes($item.Path, $item.Original) }
            throw
        }
        Write-Host ('Backup: ' + $backup)
    } else {
        Write-Host 'Perbaikan sudah terpasang.' -ForegroundColor Yellow
    }
    $php = Get-Command php.exe -CommandType Application -ErrorAction SilentlyContinue | Select-Object -First 1
    if ($null -ne $php) {
        Push-Location -LiteralPath $root
        try {
            & $php.Source artisan view:clear
            if ($LASTEXITCODE -ne 0) { Write-Warning 'Jalankan php artisan view:clear secara manual.' }
        } finally { Pop-Location }
    } else {
        Write-Host 'Jika tampilan belum berubah, jalankan php artisan view:clear di terminal Laravel.'
    }
    Write-Host 'Selesai. Refresh halaman dengan Ctrl + F5.' -ForegroundColor Cyan
    exit 0
} catch {
    Write-Host ('Gagal: ' + $_.Exception.Message) -ForegroundColor Red
    exit 1
}
