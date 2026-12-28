-- Additive staging schema. Existing enquiries, tickets and staff tables are untouched.
CREATE TABLE IF NOT EXISTS enquiry_import (
  snapshot_sha256 CHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  source_row INT UNSIGNED NOT NULL,
  enquiry_ref VARCHAR(64) CHARACTER SET ascii COLLATE ascii_bin NOT NULL,
  legacy_id VARCHAR(64) NULL,
  enquiry_date VARCHAR(64) NULL,
  status VARCHAR(64) NULL,
  service VARCHAR(190) NULL,
  source_record JSON NOT NULL,
  PRIMARY KEY (snapshot_sha256, source_row),
  UNIQUE KEY uq_import_reference (enquiry_ref),
  KEY idx_import_status_date (status, enquiry_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
