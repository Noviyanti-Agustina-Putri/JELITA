$ErrorActionPreference = 'Stop'
Add-Type -AssemblyName System.Drawing
$lines = Get-Content -Encoding UTF8 -LiteralPath (Join-Path $PSScriptRoot 'skema_kolom.tsv')
$rows = foreach ($line in $lines) { $v = $line -split "`t", 6; if ($v.Count -ge 4) { [PSCustomObject]@{ Table=$v[0]; Column=$v[1]; Key=$v[3]; Ref=if($v.Count -ge 5){$v[4]}else{''} } } }
$tables = @($rows.Table | Sort-Object -Unique)
$width=2480; $columns=4; $cellWidth=600; $cellHeight=142; $top=150; $height=$top+[math]::Ceiling($tables.Count/$columns)*$cellHeight+80
$bitmap=New-Object System.Drawing.Bitmap $width,$height
$g=[System.Drawing.Graphics]::FromImage($bitmap); $g.Clear([System.Drawing.Color]::White); $g.SmoothingMode=[System.Drawing.Drawing2D.SmoothingMode]::AntiAlias
$fontTitle=New-Object System.Drawing.Font 'Arial',22,([System.Drawing.FontStyle]::Bold)
$font=New-Object System.Drawing.Font 'Arial',11
$fontSmall=New-Object System.Drawing.Font 'Arial',9
$blue=[System.Drawing.Brushes]::SteelBlue; $dark=[System.Drawing.Brushes]::DarkSlateGray; $linePen=New-Object System.Drawing.Pen ([System.Drawing.Color]::FromArgb(140,160,185)),1.2
$g.DrawString('JELITA — Relasi tabel database', $fontTitle, $dark, 35, 20)
$g.DrawString('Garis = relasi foreign key; PK = kunci utama; FK = referensi. Lihat erd.mmd dan skema_kolom.tsv untuk kolom lengkap.', $font, $dark, 38, 80)
$position=@{}; for($i=0;$i -lt $tables.Count;$i++){ $position[$tables[$i]]=@((40 + ($i % $columns) * $cellWidth), ($top + [math]::Floor($i / $columns) * $cellHeight)) }
foreach($r in $rows){if($r.Ref -and $position.ContainsKey($r.Ref)){ $a=$position[$r.Ref];$b=$position[$r.Table];$g.DrawLine($linePen,[single]($a[0]+270),[single]($a[1]+48),[single]($b[0]+270),[single]($b[1]+48)) }}
foreach($name in $tables){$p=$position[$name];$rect=New-Object System.Drawing.Rectangle $p[0],$p[1],540,110;$g.FillRectangle([System.Drawing.Brushes]::White,$rect);$g.DrawRectangle([System.Drawing.Pens]::LightSteelBlue,$rect);$g.FillRectangle($blue,$p[0],$p[1],540,28);$g.DrawString($name,$font,[System.Drawing.Brushes]::White,($p[0]+8),($p[1]+5));$pk=(@($rows|Where-Object {$_.Table -eq $name -and $_.Key -eq 'PRI'}|ForEach-Object {$_.Column}) -join ', ');$fk=(@($rows|Where-Object {$_.Table -eq $name -and $_.Ref}|ForEach-Object {$_.Column+' → '+$_.Ref}) -join ', ');if(!$pk){$pk='—'};if(!$fk){$fk='—'};$g.DrawString('PK: '+$pk,$fontSmall,$dark,($p[0]+8),($p[1]+36));$text='FK: '+$fk;if($text.Length -gt 94){$text=$text.Substring(0,91)+'...'};$g.DrawString($text,$fontSmall,$dark,($p[0]+8),($p[1]+62)) }
$bitmap.Save((Join-Path $PSScriptRoot 'erd.png'),[System.Drawing.Imaging.ImageFormat]::Png)
$g.Dispose();$bitmap.Dispose();$font.Dispose();$fontSmall.Dispose();$fontTitle.Dispose();$linePen.Dispose()
