$dirs = @("f:\kaveh\Projects\pezeshket\pages", "f:\kaveh\Projects\pezeshket\includes")
$files = Get-ChildItem -Path $dirs -Filter "*.php" -File

foreach ($file in $files) {
    $lines = Get-Content $file.FullName
    for ($i = 0; $i -lt $lines.Count; $i++) {
        $line = $lines[$i]
        $trimmed = $line.TrimStart()

        # Skip PHP/HTML comments starting with //
        if ($trimmed -match '^//') { continue }

        # Must contain one of the target attributes/keywords
        if ($line -notmatch 'href=|action=|src=|Location') { continue }

        # Skip lines already using BASE
        if ($line -match 'BASE') { continue }

        # Skip anchor-only links
        if ($line -match "href=[`"']#") { continue }

        # Skip tel: and mailto:
        if ($line -match 'tel:|mailto:') { continue }

        # Match bare "/" paths: href="/...", action="/...", src="/...", Location: /...
        # Exclude "//" (protocol-relative or comments) and already-excluded patterns
        $matched = $false
        if ($line -match 'href=[`"'']/[^`"''/]') { $matched = $true }
        if ($line -match 'action=[`"'']/[^`"''/]') { $matched = $true }
        if ($line -match 'src=[`"'']/[^`"''/]') { $matched = $true }
        if ($line -match 'Location:\s*/[^/]') { $matched = $true }
        # Also catch href="/" alone
        if ($line -match 'href=[`"'']/$') { $matched = $true }
        if ($line -match "href=[`"''][/][`"']") { $matched = $true }

        if ($matched) {
            Write-Output "$($file.Name) : Line $($i + 1) : $($line.TrimEnd())"
        }
    }
}
