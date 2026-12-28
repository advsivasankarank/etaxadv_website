# Phase 1 — Enquiry data mapping and MySQL rehearsal

JSON remains authoritative for consultations. `install.sql` defines an older `enquiries` table with a narrower status enum; it is not used by current intake. Existing tables are not altered. `migrations/001_enquiry_import.sql` proposes a separately named InnoDB rehearsal table for a future integrated Lead, Enquiry and Appointment Management System. `scripts/import-enquiries.php` imports a frozen copy and compares every row and field. It is CLI-only and does not switch the application to MySQL.

| JSON field(s) | Legacy `install.sql::enquiries` | Proposed rehearsal mapping |
|---|---|---|
| `id` | `id`, numeric PK | `legacy_id` projection; exact original type/value in `source_record.id`. It is not unique because historic IDs can repeat. |
| `enquiry_ref` | Missing | `enquiry_ref` unique; existing reference retained. Historic missing references are generated deterministically from snapshot digest and row number. The historic JSON is unchanged. |
| `enquiry_date` | `enquiry_date` DATETIME | `enquiry_date` projection + source value; no time zone or date coercion at import. |
| `status` | Narrow enum (`new`, `contacted`, `converted`, `closed`) | `status` text projection + source value; includes `appointment_fixed`, `consultation_completed`, and any historical spelling. No stage remapping in Phase 1. |
| `service` | `service` | `service` projection + `source_record.service`. |
| `name`, `mobile`, `email`, `organisation`, `preferred_time`, `message`, `source_page`, `ip_address` | Same named columns | Each copied unchanged to its corresponding `source_record` JSON key. |
| `consultation_mode`, `preferred_date`, `consent_at` | Missing | Each copied unchanged to its same-named key. No inferred consent for older records. |
| `handled_by`, `updated_by_email`, `updated_at` | Missing | Each copied unchanged to its same-named key. |
| `contact_outcome`, `contact_notes`, `contacted_at`, `followup_date`, `followup_time` | Missing | Each copied unchanged to its same-named key. |
| `appointment_mode_actual`, `appointment_date`, `appointment_time`, `confirmation_mode`, `appointment_location`, `contact_person`, `appointment_notes` | Missing | Each copied unchanged to its same-named key. |
| `meeting_platform`, `meeting_link`, `meeting_notes` | Missing | Each copied unchanged to its same-named key. |
| `consultation_outcome`, `appointment_outcome`, `consultation_summary`, `next_step_owner` | Missing | Each copied unchanged. Both outcome keys remain distinct even if they differ. |
| `service_order_no`, `service_finalized`, `estimated_fees`, `assigned_to`, `expected_start_date` | Missing | Each copied unchanged. Fee and staff values are not coerced. |
| `closure_reason`, `closure_notes` | Missing | Each copied unchanged to its same-named key. |
| `created_at` | Database-generated TIMESTAMP | Preserved if present in JSON. Migration does not invent it. |
| Any additional field | No assumption | Preserved in `source_record`, including nested structures and explicit nulls. |

`snapshot_sha256` and `source_row` are import metadata, together identifying a row independently of the old ID. The import avoids overwriting preexisting rows. An exact repeat reconciles and performs no new inserts. Malformed JSON, invalid/duplicate references, projection overflow or changed stored fields stop the import. The script is designed for one frozen snapshot per rehearsal; it is not a live synchroniser or a merge of overlapping snapshots. Any existing records in the legacy MySQL `enquiries` table require a separate authorised inventory and reconciliation before cutover.

## Rehearsal and rollback

1. Create a private, consistent snapshot after pausing writes or taking a coordinated file snapshot. Preserve the original SHA-256 and compare expected record counts. Use synthetic data for the staging rehearsal.
2. Run `php scripts/import-enquiries.php --dry-run /private/enquiries.json` (no DB connection). Apply the additive SQL with a staging migration account. Set `ETA_APP_ENV=staging`, `ETA_ALLOW_ENQUIRY_IMPORT=1` and the isolated database environment before applying. Keep this opt-in unset on production.
3. Run `php scripts/import-enquiries.php --apply-staging /private/enquiries.json` and then `php scripts/import-enquiries.php --verify-staging /private/enquiries.json`. The transaction compares source and target counts, normalised JSON structures and each projected field. Preserve the output with the digest; independently check workflow and conversion details on representative samples. The local rehearsal reconciled 23 synthetic records, including repeat legacy numeric IDs, appointment/conversion fields, unknown nested fields and explicit nulls. Repeating the same import kept the target count at 23 for that snapshot.
4. If a rehearsal needs reversing, use the dedicated staging database and the exact verified snapshot digest. First check the row count for that digest, then remove only that digest's rows inside a transaction and verify the remaining snapshots. The original JSON is untouched. Restore the staging SQL dump if a separate staging issue requires it. Production migration, cutover, and any reconciliation of live database rows require separate approval.
