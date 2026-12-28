<?php

function private_json_read(string $path): array {
  if (!file_exists($path)) return [];
  $contents = file_get_contents($path);
  if ($contents === false) throw new RuntimeException('Cannot read private records.');
  $records = json_decode($contents, true, 512, JSON_THROW_ON_ERROR);
  if (!is_array($records) || !array_is_list($records)) {
    throw new RuntimeException('Invalid private record list.');
  }
  return $records;
}

/** Serialize all writers and replace the data file only after a complete write. */
function private_json_update(string $path, callable $update): mixed {
  $dir = dirname($path);
  if (!is_dir($dir) && !mkdir($dir, 0700, true) && !is_dir($dir)) {
    throw new RuntimeException('Cannot create private storage.');
  }
  $lock = fopen($path . '.lock', 'c');
  if ($lock === false) throw new RuntimeException('Cannot open private storage lock.');
  $temp = false;
  try {
    if (!flock($lock, LOCK_EX)) throw new RuntimeException('Cannot lock private storage.');
    $records = private_json_read($path);
    [$updated, $result] = $update($records);
    if ($updated === $records) return $result;
    $data = json_encode($updated, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    $temp = tempnam($dir, '.records-');
    if ($temp === false || file_put_contents($temp, $data) !== strlen($data) || !rename($temp, $path)) {
      throw new RuntimeException('Cannot persist private records.');
    }
    return $result;
  } finally {
    if ($temp !== false && is_file($temp)) unlink($temp);
    fclose($lock);
  }
}
