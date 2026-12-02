$P = 'C:/xampp/php/php.exe'
$ts = [guid]::NewGuid().ToString()
$arg = $env:TEMP + '_run_' + $ts + '.php'
$t = 'out_' + $ts + '.txt'
$e = 'err_' + $ts + '.txt'
$txt = '===== AUTHORS (danh sách tác giả trong DB) =====`n'
$txt += 'ID\tNAME`n'
$conn = 'mysql:host=127.0.0.1;port=3306;dbname=comp1841;charset=utf8mb4'
foreach ($r in (new PDO($conn))->query('SELECT id, name FROM author ORDER BY id')) {
    $txt += ($r['id'] . "\t" . $r['name']) . "`n"
}
$txt += '`n===== JOKE TABLE SCHEMA =====`n'
try {
    $schema = (new PDO($conn))->query('SHOW CREATE TABLE joke')->fetch(PDO::FETCH_ASSOC)
    $txt += $schema['Definition'] . "`n`n"
    $joketest = (new PDO($conn))->query('SELECT id, joketext, authorid FROM joke ORDER BY id')->fetchAll(PDO::FETCH_ASSOC)
    foreach ($joketest as $j) { $txt += "#" . $j['id'] . " | authorid=" . $j['authorid'] . " | " . $j['joketext'] . "`n" }
} catch (Exception $ex) { $txt += "ERR: " . $ex->getMessage() . "`n" }
Get-Process -Id 0 | Out-Null
"---- " + (Start-Process -FilePath $P -ArgumentList '-f' $arg -RedirectStandardOutput $arg . 'o.txt' -RedirectStandardError $arg . 'e.txt').ToString()
