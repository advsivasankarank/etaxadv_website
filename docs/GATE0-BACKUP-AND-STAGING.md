# Gate 0 — Backup, staging, and restoration

The local baseline is `main` at `501f3d0`, tagged `pre-enhancement-backup`. A verified Git bundle containing both refs was saved outside the checkout as `%LOCALAPPDATA%\Temp\opencode\etaxadv-gate0.bundle` (SHA-256 `D46BD4CC3CF5AED5530A2C1FE73CCFDB3D1EF763DEBE4EDC166D242355579F3A`). It backs up tracked source and history only. A separate local file archive and MariaDB dump were created and restored using synthetic records. No production backup, database access, or file transfer was performed.

## Hostinger backup — after authorisation and before installation

1. Inventory the real document root, PHP version and extensions, active database(s), database and file storage locations, PHP-FPM environment, cron jobs, and mail transport. Record secret **names** in the change log; keep values in the approved secret store. Use Hostinger access directly; never request or send production credentials in chat.
2. Freeze writes to the site or take coordinated hosting snapshots. Back up the full document root, hidden files included, and any runtime files outside it. Keep all backups in an access-restricted directory outside the web root. On Linux use:

   ```sh
   bash scripts/backup-files.sh /home/<account>/public_html /home/<account>/private-backups/phase1
   cd /home/<account>/private-backups/phase1
   sha256sum -c etaxadv-files-<timestamp>.sha256
   tar -tzf etaxadv-files-<timestamp>.tar.gz
   ```

   For Windows, use `scripts/backup-files.ps1 -Source <source> -BackupDir <private-folder>` where the destination has a restrictive NTFS ACL. Neither archive format is encrypted by default. Store offsite copies encrypted with restricted access.
3. Export every database used by the affected site through hPanel/phpMyAdmin, or use `mysqldump --single-transaction --routines --triggers --events` with a protected option file (`--defaults-extra-file` first) or interactive login. Save the dump outside `public_html` with restrictive permissions, checksum it, and import it into an isolated verification database. Compare row counts and samples for each operational table. Include `support/data/`, `storage/support-auth/` and any tool runtime storage in the file backup. Make a separate note of verified staff account counts and the location of the live enquiry store.

## Isolated staging

1. Check out `website-enhancement-2027` in a separate private folder or password-protected staging virtual host. Use synthetic staff accounts and client data. Replace repository seed user stores in the staging copy with empty or synthetic fixtures. Use a dedicated empty MariaDB/MySQL database and least-privilege credentials; load `support/install.sql` into that database. Provision test moderator accounts explicitly. The local tests used PHP 8.2 with `mbstring` and `pdo_mysql` and MariaDB 11.4.
2. Set `ETA_APP_ENV=staging`, `ETA_SUPPORT_DB_HOST`, `ETA_SUPPORT_DB_PORT` (optional, defaults to 3306), `ETA_SUPPORT_DB_NAME`, `ETA_SUPPORT_DB_USER`, `ETA_SUPPORT_DB_PASS` and `ETA_STAFF_ORIGIN` in the process/hosting environment. Use a staging-only reset origin. For test mail, set `ETA_MAIL_CAPTURE_FILE` to a writable file **outside** the web root; non-production writes there and never sends mail to recipients. Restrict access and delete the capture through the agreed retention process. Leave tracking IDs unset. Leave proxy trust disabled unless the host confirms header sanitisation and provides exact upstream proxy IPs. For a trusted proxy, set `ETA_TRUST_PROXY=1` and an explicit comma-separated `ETA_TRUSTED_PROXY_IPS`; optionally set `ETA_TRUSTED_PROXY_HEADER` if the trusted hosting stack appends to or overwrites a different header.
3. For a local run from the staging checkout:

   ```sh
   php -d display_errors=0 -S 127.0.0.1:8087 -t . scripts/staging-router.php
   ```

   This router emulates sensitive-path denials because the PHP dev server does not process `.htaccess`. On a separate Hostinger staging host, confirm Apache/LiteSpeed applies the actual rules and no private file or archive is served. Use access control for the entire staging host.
4. Run `scripts/test-phase1.ps1 -MailCapture <capture-path>`. The repeatable HTTP suite expects a fresh staging copy and a seed `admin@example.test` (`Synthetic-Admin-2027`), `bo@example.test` (`Synthetic-Office-2027`) and a testimonial DB user `synthetic_moderator` (`Synthetic-Moderator-2027`), with password hashes generated via PHP. These are **test fixtures only**. It changes the test admin password and writes synthetic enquiries/tickets. Recreate the test fixtures before repeating. Run the separate migration rehearsal described in [DATA-MAPPING.md](DATA-MAPPING.md). Check webserver logs, TLS cookies, Google Maps, staff permissions, DB/mail health and existing application links before requesting release approval.

## Restoration and release safeguards

- Promote source changes only once management approves release. Treat `support/data/`, `storage/support-auth/`, `storage/etds-qc/` runtime data and server-only configuration as preserved paths. Never overwrite live account files with repository seeds. Copy approved portraits separately when available; Phase 1's monograms are fallbacks.
- On rollback, pause writes. Restore prior PHP/assets/server rules from the verified archive or the baseline ref. **Keep any post-release enquiry and ticket records**: take an incident snapshot before replacing anything. This phase leaves the enquiry JSON format backward compatible. Restore data from the backup only where damaged, into an isolated directory or database first; reconcile post-backup writes before cutover. An unconditional full dump import over live data can lose those writes.
- The proposal table `enquiry_import` is never read by the application. For a migration rehearsal rollback, remove only the staging snapshot's rows per [DATA-MAPPING.md](DATA-MAPPING.md) or discard the isolated staging database. Do not modify live data.
- After restore, compare file checksums and row counts; repeat smoke tests for home, contact, ticket tracking, staff/BO authentication, appointment continuity and fintech entry points.
