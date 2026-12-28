# Phase 1 completion report — E Tax Advisors Private Limited

Review branch: `website-enhancement-2027`. Baseline: `main` at `501f3d0` (`pre-enhancement-backup`). See the branch log for the implementation commit. Production, `main`, and the production database were not changed. Phase 2 has not started.

## Defects corrected

| Area | Change and result |
|---|---|
| Six unhandled consultation forms | GST Notice Response, Income Tax Notice Response, Labour Law & HR Compliance, Litigation & Representation, Manufacturing Compliance, and Trust & NGO Advisory now use the shared submission handler and display a receipt or validation error. |
| Existing enquiry and appointment submissions | Fixed the shared handler's requirement for a consultation mode on forms without that field, and removed the unused POST path on Why Choose Us. The main Contact form retains its online/office choice and preferred date/time, and offers Accounting & Bookkeeping. All 21 rendered consultation forms use the existing staff workflow. New enquiries receive a unique reference, appear in Consultation Workflow, and retain the existing numeric ID. Existing CSV columns retain their original order, with reference and consent appended. |
| Enquiry data loss risk | Intake and staff updates now share an exclusive read–modify–replace lock. New numeric IDs use the highest stored ID. Write failures surface an error and malformed existing JSON is not silently treated as an empty file. Legacy JSON keys and appointment and conversion fields are retained. |
| Client support | Restored `/support/submit.php` and `/support/status.php`. Submission uses the existing MySQL `tickets` table when configured and returns a ticket ID. Tracking requires that ID and the registered mobile number; the public view exposes status and date only. Staff can update status from the existing dashboard. New ticket, client acknowledgement (when email is supplied), and enquiry notifications are sent through the same mail abstraction; transport failures are explicitly logged and stored records remain available to staff. |
| Links, assets and Maps | Restored the worksheet URL with a browser-only, AY 2026–27 arithmetic working sheet. Added brand icons, share image and monogram fallbacks; real portraits take precedence when supplied separately. Corrected the ignored page OG image setting. Allowed only the needed Google Maps embed path on the Contact page and added an iframe title. Existing map coordinates are retained pending business verification. |
| Brand and claims | Removed unverified Google star displays, conflicting client/team/experience figures and identified guarantees/response-time promises. The company's 2015 incorporation is presented separately from the founder’s professional experience. Removed the unapproved GST price range from structured data. Footer social links appear only when valid HTTPS URLs are configured. No ISO claim was added. |

## Security improvements and history review

- Consultation and ticket forms apply CSRF validation, server-side input checks, rate limits and a honeypot. Intake additionally requires enquiry-specific privacy consent. Tracking is POST-only for lookups, rate-limited by IP and marked `no-store`. Foreign forwarding headers are ignored unless the direct peer appears in the configured exact-IP allowlist; trusted chains are read from right to left.
- Staff login, reset, and workflow changes use CSRF checks. Staff and testimonial moderation logout require POST and a valid token. Enquiry staff sessions use strict session IDs, regeneration at login, `HttpOnly`/`SameSite` cookies, `Secure` on HTTPS, idle and absolute limits, and invalidation on password change or account deactivation. Existing admin and BO roles and accounts remain in the original store. Old staff browser sessions must sign in again. Reset links use a configured origin, are single-use and expire after 30 minutes. A private activity log records staff login, reset, and status changes.
- Apache rules deny direct requests for private storage and common configuration/backup files. CSV export neutralises text that spreadsheet applications could interpret as a formula. Database access remains environment-backed, with bound parameters on ticket writes/lookups.
- A targeted all-ref history scan identified bcrypt material in historical `support/config.php`, `support/install.sql`, `storage/etds-qc/users.json`, `fintech/etds-qc/bootstrap_runtime.php` and `fintech/etds-qc/tools/provision_admin.php`. Checked literal DB-password definitions were placeholders; the scan is not proof every historical secret is absent. This branch removes unused legacy hashes from the support config and stops seeding the old testimonial password hash on new installs. Historical copies remain. Have an authorised administrator identify any active or reused credentials, rotate them, verify GitHub access and forks, and move live auth data to server-only storage. Review any need for a coordinated history rewrite only after rotation and approval.

## Actual validation

| Check | Result |
|---|---|
| PHP 8.2 syntax | 95 PHP files linted successfully. |
| Local HTTP on PHP 8.2 + MariaDB 11.4 | All 21 consultation submissions returned distinct references. Invalid CSRF, absent consent, honeypot and invalid mobile were rejected. Appointment, conversion, dashboard visibility and CSV fields were checked on persisted records. |
| Support | Submitted a ticket to MariaDB, confirmed staff receipt and client acknowledgement via the local mail capture, rejected an incorrect mobile, and verified that changing status in staff view was reflected in public tracking. |
| Staff & moderation | Tested staff login, BO role restrictions, account creation, CSRF-protected status update, secure reset link and single use, POST logout, and testimonial login/logout. Validated login throttling and trusted proxy behaviour with a synthetic allowlist. |
| Assets and browser | Local HTTP served icons, share image, monograms, profile pages, tool and fintech entry points. Chromium loaded the Google Maps iframe and calculated a synthetic worksheet example (₹8,20,000 gross, ₹50,000 deductions, ₹7,70,000 balance). |
| Private paths | Local staging router returned denials for representative JSON, config, Git and SQL paths. Hostinger enforcement of `.htaccess` must be confirmed on a separate Hostinger staging host. |
| Migration and backup | Staging applied and verified 23 synthetic rows, then repeated with no extra rows. A synthetic file archive was restored and compared by checksum. A synthetic database dump was restored into a separate database and ticket/import counts matched. |

Evidence and reproduction: [Gate 0 instructions](GATE0-BACKUP-AND-STAGING.md), [mapping and rollback](DATA-MAPPING.md), [`scripts/test-phase1.ps1`](../scripts/test-phase1.ps1), [`migrations/001_enquiry_import.sql`](../migrations/001_enquiry_import.sql), and [`scripts/import-enquiries.php`](../scripts/import-enquiries.php).

## Files changed

**Modified**

- Root and shared: `.gitignore`, `.htaccess`, `robots.txt`, `includes/contact-handler.php`, `includes/footer.php`, `includes/header.php`, `includes/runtime_config.php`, `includes/security.php`, `includes/testimonials.php`, `includes/trust-badges.php`, `content/trust-sections.php`.
- Staff/security: `admin/_auth.php`, `admin/enquiries.php`, `admin/forgot_password.php`, `admin/login.php`, `admin/password_management.php`, `admin/reset_password.php`, `support/config.php`, `support/install.sql`, `testimonial/admin/dashboard.php`, `testimonial/admin/login.php`, `testimonial/admin/logout.php`.
- Public: `about.php`, `client-support.php`, `contact.php`, `e-hr.php`, `e-pani.php`, `etax-academy.php`, `gst-consultant-chennai.php`, `gst-consultant-puducherry.php`, `gst-notice-response.php`, `income-tax-consultant-chennai.php`, `income-tax-consultant-puducherry.php`, `income-tax-notice-response.php`, `index.php`, `labour-law-compliance.php`, `labour-law-hr-compliance.php`, `litigation-representation.php`, `manufacturing-compliance.php`, `project-report-cma.php`, `roc-company-compliance.php`, `salpro.php`, `services.php`, `tds-return-filing.php`, `team.php`, `team/ks-sivasankaran.php`, `team/s-muthulakshmi.php`, `trust-ngo-advisory.php`, `trust-society-registration.php`, `why-choose-us.php`.

**New**

- Application: `admin/support-tickets.php`, `includes/consultation-form.php`, `includes/private-json.php`, `storage/.htaccess`, `support/data/.htaccess`, `support/status.php`, `support/submit.php`, `support/ticket-storage.php`, `tools/tax-working-ay2026-27.php`.
- Assets: `apple-touch-icon.png`, `favicon.ico`, `assets/img/og-image.jpg`, `assets/img/ks-monogram.jpg`, `assets/img/sm-monogram.jpg`.
- Migration, tests and procedures: `migrations/001_enquiry_import.sql`, `scripts/backup-files.ps1`, `scripts/backup-files.sh`, `scripts/generate-brand-assets.ps1`, `scripts/import-enquiries.php`, `scripts/staging-router.php`, `scripts/test-phase1.ps1`, `docs/DATA-MAPPING.md`, `docs/GATE0-BACKUP-AND-STAGING.md`, `docs/PHASE1-REPORT.md`.

## Management review and recommendation for Phase 2

1. Verify the live file layout, legacy enquiry and ticket inventories, database configuration, staff account preservation, mail deliverability, proxy settings and `.htaccess` behaviour on a private Hostinger staging host. Capture and verify production backups before any approved release.
2. Confirm the official map pin, portrait permissions, company/founder claims, Google Business Profile and social URLs. Obtain legal approval for the commercial-versus-advocacy distinction, promotional copy, testimonial use, privacy/consent wording, retention and acknowledgement mail. Keep unverified ISO details unpublished.
3. Approve any credential rotation and history remediation separately. If access logs indicate private records were served previously, investigate through the organisation’s incident and privacy processes.
4. For Phase 2, first agree on the legacy JSON/MySQL inventory, deduplication and stage mapping, staff permission matrix, follow-up rules and rollback ownership. Then rehearse the integrated lead/enquiry/appointment cutover in staging. Prefer extending `/admin/enquiries.php` as the common workflow; no independent CRM or tracking activation is required at this gate.
