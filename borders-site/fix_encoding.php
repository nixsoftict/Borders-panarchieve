<?php
/*
 * One-time repair for garbled characters (e.g. "Akpanâ€™s" instead of "Akpan’s").
 *
 * Cause: older text was saved as UTF-8 bytes inside latin1 columns. The database
 * connection now reads those columns as latin1 and converts them again, so every
 * curly quote, dash and accent comes out double-encoded.
 *
 * What it does, per text column that holds non-ASCII text:
 *   1. converts the column to utf8mb4 (TEXT becomes MEDIUMTEXT so nothing is cut);
 *   2. repairs only values that are double-encoded. Text that is already correct
 *      (for example the Feature Articles) is left exactly as it is.
 *
 * Use:   fix_encoding.php?key=KEY               preview, changes nothing
 *        fix_encoding.php?key=KEY&mode=apply    makes the changes (back up first)
 * Delete this file from the server when done.
 */
require_once('Connections/book.php');

$KEY = 'b7Qm2xVd9Lk4';
if (!isset($_GET['key']) || $_GET['key'] !== $KEY) {
  header('HTTP/1.0 404 Not Found');
  exit;
}
$apply = isset($_GET['mode']) && $_GET['mode'] === 'apply';
@set_time_limit(0);

$PDO->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$PDO->exec("SET NAMES utf8mb4");

// Tables that hold logins or sign-ups: not touched.
$skipTables = array('adminuser', 'newsletter_signups');

// Windows-1252 characters in 0x80-0x9F (MariaDB "latin1" is Windows-1252).
$CP1252 = array(0x20AC => 0x80, 0x201A => 0x82, 0x0192 => 0x83, 0x201E => 0x84, 0x2026 => 0x85,
  0x2020 => 0x86, 0x2021 => 0x87, 0x02C6 => 0x88, 0x2030 => 0x89, 0x0160 => 0x8A, 0x2039 => 0x8B,
  0x0152 => 0x8C, 0x017D => 0x8E, 0x2018 => 0x91, 0x2019 => 0x92, 0x201C => 0x93, 0x201D => 0x94,
  0x2022 => 0x95, 0x2013 => 0x96, 0x2014 => 0x97, 0x02DC => 0x98, 0x2122 => 0x99, 0x0161 => 0x9A,
  0x203A => 0x9B, 0x0153 => 0x9C, 0x017E => 0x9E, 0x0178 => 0x9F);

// Rows of one column that contain non-ASCII text. Without a primary key, each distinct value once.
function fetch_rows($PDO, $table, $col, $pk) {
  $where = "`$col` IS NOT NULL AND `$col` <> '' AND `$col` REGEXP '[^ -~\\t\\r\\n]'";
  if ($pk) return $PDO->query("SELECT `$pk` AS pk, `$col` AS v FROM `$table` WHERE $where")->fetchAll(PDO::FETCH_ASSOC);
  // De-duplicate in PHP: SQL DISTINCT would merge values that differ only in letter case.
  $seen = array();
  foreach ($PDO->query("SELECT `$col` AS v FROM `$table` WHERE $where")->fetchAll(PDO::FETCH_ASSOC) as $r) $seen[$r['v']] = true;
  $out = array();
  foreach (array_keys($seen) as $v) $out[] = array('pk' => null, 'v' => (string)$v);
  return $out;
}

function h($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }

function is_utf8($s) { return preg_match('//u', $s) === 1; }

// UTF-8 string -> list of code points (input is known to be valid UTF-8).
function code_points($s) {
  $out = array(); $len = strlen($s); $i = 0;
  while ($i < $len) {
    $c = ord($s[$i]);
    if ($c < 0x80) { $out[] = $c; $i += 1; }
    elseif ($c < 0xE0) { $out[] = (($c & 0x1F) << 6) | (ord($s[$i+1]) & 0x3F); $i += 2; }
    elseif ($c < 0xF0) { $out[] = (($c & 0x0F) << 12) | ((ord($s[$i+1]) & 0x3F) << 6) | (ord($s[$i+2]) & 0x3F); $i += 3; }
    else { $out[] = (($c & 0x07) << 18) | ((ord($s[$i+1]) & 0x3F) << 12) | ((ord($s[$i+2]) & 0x3F) << 6) | (ord($s[$i+3]) & 0x3F); $i += 4; }
  }
  return $out;
}

// Undo one level of double encoding. Returns the repaired text, or the input
// unchanged when it is not double-encoded.
function undo_once($s) {
  global $CP1252;
  if (!preg_match('/[\x80-\xFF]/', $s)) return $s;           // plain ASCII
  $bytes = '';
  foreach (code_points($s) as $cp) {
    if ($cp < 0x80 || ($cp >= 0xA0 && $cp <= 0xFF) || ($cp >= 0x80 && $cp <= 0x9F)) $bytes .= chr($cp);
    elseif (isset($CP1252[$cp])) $bytes .= chr($CP1252[$cp]);
    else return $s;                                          // a real character outside latin1: not garbled
  }
  if ($bytes === $s || !is_utf8($bytes)) return $s;          // not a UTF-8 byte sequence: leave it
  return $bytes;
}

function repair($s) {
  if ($s === null || !is_utf8($s)) return $s;
  for ($n = 0; $n < 3; $n++) {                               // text can be encoded twice over
    $t = undo_once($s);
    if ($t === $s) break;
    $s = $t;
  }
  return $s;
}

// Short "before -> after" excerpt around the first difference.
function excerpt($a, $b) {
  $i = 0; $m = min(strlen($a), strlen($b));
  while ($i < $m && $a[$i] === $b[$i]) $i++;
  $start = max(0, $i - 40);
  while ($start > 0 && (ord($a[$start]) & 0xC0) === 0x80) $start--;
  $cut = function ($s) use ($start) {
    $t = substr($s, $start, 120);
    while ($t !== '' && !is_utf8($t)) $t = substr($t, 0, -1);
    return ($start > 0 ? '…' : '') . strip_tags($t);
  };
  return array($cut($a), $cut($b));
}

$db = $PDO->query("SELECT DATABASE()")->fetchColumn();
$cols = $PDO->prepare("SELECT TABLE_NAME, COLUMN_NAME, COLUMN_TYPE, DATA_TYPE, CHARACTER_SET_NAME, IS_NULLABLE, COLUMN_DEFAULT
  FROM information_schema.COLUMNS WHERE TABLE_SCHEMA = ? AND DATA_TYPE IN ('char','varchar','tinytext','text','mediumtext','longtext')
  ORDER BY TABLE_NAME, ORDINAL_POSITION");
$cols->execute(array($db));
$byTable = array();
foreach ($cols->fetchAll(PDO::FETCH_ASSOC) as $c) {
  if (in_array(strtolower($c['TABLE_NAME']), $skipTables)) continue;
  $byTable[$c['TABLE_NAME']][] = $c;
}
$pkq = $PDO->prepare("SELECT COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = ? AND TABLE_NAME = ? AND CONSTRAINT_NAME = 'PRIMARY'");

header('Content-Type: text/html; charset=utf-8');
echo "<!DOCTYPE html><html><head><meta charset='utf-8'><title>Fix encoding</title>
<style>body{font-family:Arial,sans-serif;margin:20px;max-width:1100px}table{border-collapse:collapse;width:100%;margin:8px 0 22px}td,th{border:1px solid #ccc;padding:5px;font-size:13px;vertical-align:top;text-align:left}.b{color:#b00}.a{color:#070}.note{background:#ffd;padding:10px;border:1px solid #cc9}</style></head><body>";
echo "<h2>Fix garbled characters: " . ($apply ? "APPLY" : "PREVIEW (nothing is changed)") . "</h2>";

$totalRows = 0; $totalCols = 0; $altered = 0; $errors = 0;
foreach ($byTable as $table => $columns) {
  $pkq->execute(array($db, $table));
  $pk = $pkq->fetchColumn();   // tables without a primary key are matched on the exact old text instead

  foreach ($columns as $c) {
    $col = $c['COLUMN_NAME'];
    $rows = fetch_rows($PDO, $table, $col, $pk);
    if (!$rows) continue;                                     // ASCII only: nothing to do

    $changes = array();
    foreach ($rows as $r) {
      $fixed = repair($r['v']);
      if ($fixed !== $r['v']) $changes[] = array($r['pk'], $r['v'], $fixed);
    }
    $needsAlter = strtolower((string)$c['CHARACTER_SET_NAME']) !== 'utf8mb4';
    if (!$changes && !$needsAlter) continue;

    echo "<h3>" . h($table) . "." . h($col) . " <small>(" . h($c['COLUMN_TYPE']) . ", " . h($c['CHARACTER_SET_NAME']) . ")</small>: "
      . count($changes) . " of " . count($rows) . " rows with special characters need repair</h3>";

    if ($apply) {
      try {
        if ($needsAlter) {
          $type = $c['COLUMN_TYPE'];
          if ($c['DATA_TYPE'] === 'text') $type = 'mediumtext';
          if ($c['DATA_TYPE'] === 'tinytext') $type = 'text';
          $null = $c['IS_NULLABLE'] === 'YES' ? 'NULL' : 'NOT NULL';
          $def = ($c['COLUMN_DEFAULT'] !== null && $c['COLUMN_DEFAULT'] !== 'NULL') ? ' DEFAULT ' . $c['COLUMN_DEFAULT'] : ($c['IS_NULLABLE'] === 'YES' ? ' DEFAULT NULL' : '');
          $PDO->exec("ALTER TABLE `$table` MODIFY `$col` $type CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci $null$def");
          $altered++;
          // Re-read after conversion: the stored text is now utf8mb4.
          $changes = array();
          foreach (fetch_rows($PDO, $table, $col, $pk) as $r) {
            $fixed = repair($r['v']);
            if ($fixed !== $r['v']) $changes[] = array($r['pk'], $r['v'], $fixed);
          }
        }
        $upd = $pk ? $PDO->prepare("UPDATE `$table` SET `$col` = ? WHERE `$pk` = ?")
                   : $PDO->prepare("UPDATE `$table` SET `$col` = ? WHERE `$col` = ? COLLATE utf8mb4_bin");
        foreach ($changes as $ch) $upd->execute(array($ch[2], $pk ? $ch[0] : $ch[1]));
        echo "<p class='a'>Done: column " . ($needsAlter ? "converted to utf8mb4, " : "") . count($changes) . " rows repaired.</p>";
      } catch (Exception $e) {
        $errors++;
        echo "<p class='b'>Error: " . h($e->getMessage()) . "</p>";
        continue;
      }
    } else {
      echo "<p>" . ($needsAlter ? "Column will be converted to utf8mb4. " : "") . "Examples:</p><table><tr><th>id</th><th>Now</th><th>After repair</th></tr>";
      foreach (array_slice($changes, 0, 3) as $ch) {
        list($before, $after) = excerpt($ch[1], $ch[2]);
        echo "<tr><td>" . ($pk ? h($ch[0]) : '-') . "</td><td class='b'>" . h($before) . "</td><td class='a'>" . h($after) . "</td></tr>";
      }
      echo "</table>";
    }
    $totalRows += count($changes); $totalCols++;
  }
}

echo "<div class='note'><b>Summary:</b> $totalCols columns, $totalRows rows " . ($apply ? "repaired; $altered columns converted to utf8mb4; $errors errors." : "would be repaired.") . "</div>";
if (!$apply) echo "<p>Back up the database first (phpMyAdmin, Export), then open this page again with <code>&amp;mode=apply</code> added to the address.</p>";
else echo "<p><b>Now delete fix_encoding.php from the server.</b></p>";
echo "</body></html>";
