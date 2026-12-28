<?php
// Read and reconcile a frozen JSON export. No production connectivity is required.
if (PHP_SAPI !== 'cli') {
  http_response_code(404);
  exit;
}

require_once __DIR__ . '/../support/config.php';

try {
  $mode = $argv[1] ?? '';
  $path = $argv[2] ?? '';
  if (!in_array($mode, ['--dry-run', '--apply-staging', '--verify-staging'], true) || $path === '') {
    throw new InvalidArgumentException('Usage: php scripts/import-enquiries.php --dry-run|--apply-staging|--verify-staging <frozen-json>');
  }
  $json = @file_get_contents($path);
  if ($json === false) throw new RuntimeException('Cannot read source snapshot.');
  $records = json_decode($json, false, 512, JSON_THROW_ON_ERROR);
  if (!is_array($records)) throw new RuntimeException('Source must be a JSON array.');
  $snapshot = hash('sha256', $json);
  $rows = [];
  $references = [];
  foreach ($records as $position => $record) {
    if (!$record instanceof stdClass) throw new RuntimeException('Invalid source row ' . ($position + 1));
    $ref = $record->enquiry_ref ?? 'LEGACY-' . strtoupper(substr($snapshot, 0, 40)) . '-' . ($position + 1);
    if (!is_string($ref) || !preg_match('/^[A-Z0-9-]{1,64}$/D', $ref) || isset($references[$ref])) {
      throw new RuntimeException('Invalid or duplicate reference at source row ' . ($position + 1));
    }
    $references[$ref] = true;
    $row = [$position + 1, $ref];
    foreach (['id' => 64, 'enquiry_date' => 64, 'status' => 64, 'service' => 190] as $field => $max) {
      $value = $record->$field ?? null;
      if ($value !== null && ((!is_string($value) && !is_int($value)) || mb_strlen((string) $value) > $max)) {
        throw new RuntimeException("Cannot project {$field} at source row " . ($position + 1));
      }
      $row[] = $value === null ? null : (string) $value;
    }
    $row[] = json_encode($record, JSON_THROW_ON_ERROR | JSON_PRESERVE_ZERO_FRACTION | JSON_UNESCAPED_UNICODE);
    $rows[] = $row;
  }

  if ($mode !== '--dry-run') {
    if (eta_app_env() !== 'staging' || eta_config_value('ETA_ALLOW_ENQUIRY_IMPORT') !== '1') {
      throw new RuntimeException('Database commands require explicit isolated staging configuration.');
    }
    $db = db();
    $db->beginTransaction();
    try {
      $read = $db->prepare('SELECT source_row, enquiry_ref, legacy_id, enquiry_date, status, service, source_record
        FROM enquiry_import WHERE snapshot_sha256 = ? ORDER BY source_row FOR UPDATE');
      $read->execute([$snapshot]);
      $stored = $read->fetchAll(PDO::FETCH_NUM);
      if ($mode === '--apply-staging' && $stored === [] && $rows !== []) {
        $insert = $db->prepare('INSERT INTO enquiry_import
          (snapshot_sha256, source_row, enquiry_ref, legacy_id, enquiry_date, status, service, source_record)
          VALUES (?, ?, ?, ?, ?, ?, ?, ?)');
        foreach ($rows as $row) $insert->execute([$snapshot, ...$row]);
        $read->execute([$snapshot]);
        $stored = $read->fetchAll(PDO::FETCH_NUM);
      }
      if (count($stored) !== count($rows)) throw new RuntimeException('Record count mismatch.');
      foreach ($rows as $index => $expected) {
        $actual = $stored[$index];
        $actual[0] = (int) $actual[0];
        // JSON object key order may differ between MySQL and MariaDB.
        if (array_slice($actual, 0, 6) !== array_slice($expected, 0, 6)
            || reconcile_json(json_decode($actual[6], false, 512, JSON_THROW_ON_ERROR))
              !== reconcile_json($records[$index])) {
          throw new RuntimeException('Field reconciliation failed for source row ' . ($index + 1));
        }
      }
      $db->commit();
    } catch (Throwable $error) {
      if ($db->inTransaction()) $db->rollBack();
      throw $error;
    }
  }
  printf("%s: %d records; SHA-256 %s\n", $mode, count($rows), $snapshot);
} catch (PDOException) {
  fwrite(STDERR, "Database operation failed; verify staging configuration and check for duplicate references.\n");
  exit(1);
} catch (Throwable $error) {
  fwrite(STDERR, $error instanceof JsonException ? "Invalid JSON data.\n" : $error->getMessage() . "\n");
  exit(1);
}

function reconcile_json(mixed $value): mixed {
  if ($value instanceof stdClass) {
    $fields = get_object_vars($value);
    ksort($fields, SORT_STRING);
    return ['object', array_map('reconcile_json', $fields)];
  }
  return is_array($value) ? ['array', array_map('reconcile_json', $value)] : ['scalar', $value];
}
