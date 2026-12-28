<?php
require_once __DIR__ . '/includes/consultation-form.php';

$consult_result = consultation_handle_action('mfg_consult', 'Manufacturing Compliance');
contact_register_form();
$page_title = "Manufacturing Compliance Services | Factory, Labour, GST, Pollution | E Tax Advisors";
$page_description = "Integrated compliance advisory for manufacturing businesses — factory license, GST input credit, labour law, pollution board, ESI, PF, contract labour and compliance audit support. Led by experienced legal and tax professionals.";
$page_path = '/manufacturing-compliance.php';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-shell">
      <div class="hero-copy">
        <div class="hero-eyebrow">Manufacturing Compliance</div>
        <h1>Factory compliance is not optional. Every license, filing and inspection carries operational and legal risk.</h1>
        <p>
          Manufacturing businesses operate under a dense compliance framework — factory license, GST, labour laws, pollution board, ESI, PF, contract labour, shop &amp; establishment, and more. E Tax Advisors provides integrated compliance advisory that keeps your factory inspection-ready, filing-compliant and litigation-protected.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary btn-lg" href="#consult">Schedule Compliance Review</a>
          <a class="btn btn-secondary btn-lg" href="tel:+919894626300">Call +91 98946 26300</a>
        </div>
      </div>
      <div class="hero-image">
        <div class="hero-image-placeholder">
          Manufacturing Compliance<br/>
          <span style="font-size:14px;opacity:.6;margin-top:8px;display:block;">[Industrial or factory operation imagery]</span>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-header">
        <p class="section-label">Manufacturing Compliance Framework</p>
        <h2 class="section-title">Nine compliance domains that every manufacturing business must manage.</h2>
      </div>
      <div class="grid-3" style="gap:20px;">
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Factory License &amp; Renewal</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">License application, renewal, amendment and inspection readiness support under the Factories Act, 1948.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">GST — Input Tax Credit</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">ITC matching, reversal tracking, credit note management and notice response for input credit-related issues.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">ESI &amp; PF Compliance</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Registration, monthly return filing, inspection support and employee grievance resolution coordination.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Labour Law Compliance</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Contract labour, wage records, leave registers, overtime registers and all statutory register maintenance.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Pollution Board Compliance</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Consent to operate, renewals, effluent treatment record maintenance and board inspection representation.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Shop &amp; Establishment</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Registration, annual filings, employee records and local municipal compliance for administrative operations.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Fire &amp; Safety Compliance</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Fire NOC application, renewal, inspection documentation and safety compliance coordination.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Income Tax &amp; TDS</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Advance tax planning, TDS compliance on contractor payments, scrutiny assessment and notice support.</p>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Compliance Audit &amp; Health Check</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">Comprehensive compliance review, gap analysis, remediation planning and inspection readiness assessment.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-header">
        <p class="section-label">Why Manufacturing Businesses Choose Us</p>
        <h2 class="section-title">Integrated compliance management across all regulatory touchpoints.</h2>
      </div>
      <div class="grid-2" style="gap:40px;">
        <div>
          <h3 style="font-family:var(--font-display);font-size:20px;font-weight:700;margin:0 0 16px;color:var(--navy);">The Manufacturing Compliance Challenge</h3>
          <p style="color:var(--gray-600);font-size:15px;line-height:1.7;margin:0 0 16px;">
            A typical manufacturing unit deals with 15+ regulatory filings per year across factory, labour, tax, pollution and municipal departments. Most businesses rely on separate consultants for each area — creating coordination gaps, missed deadlines and inspection risk.
          </p>
          <p style="color:var(--gray-600);font-size:15px;line-height:1.7;margin:0;">
            Our model closes this gap by bringing factory, GST, labour, ESI/PF, pollution and tax compliance under one structured advisory desk with a single accountable professional.
          </p>
        </div>
        <div>
          <h3 style="font-family:var(--font-display);font-size:20px;font-weight:700;margin:0 0 16px;color:var(--navy);">What Our Manufacturing Clients Receive</h3>
          <ul class="list-clean">
            <li>Complete compliance calendar covering all regulatory deadlines</li>
            <li>Single point of contact for all factory-related compliance matters</li>
            <li>Quarterly compliance health review with gap analysis</li>
            <li>Inspection preparation support and authority-facing representation</li>
            <li>Notice response within 24 hours for urgent matters</li>
            <li>Coordination with existing auditors and legal counsel</li>
            <li>Technology-enabled tracking through e-Pani workflow system</li>
          </ul>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt" id="consult">
    <div class="container consult-shell">
      <div class="consult-info">
        <h3>Schedule a manufacturing compliance review.</h3>
        <p>We offer a structured compliance health check for manufacturing businesses. Our team will review your current compliance status, identify gaps and provide a remediation plan.</p>
        <ul>
          <li>Factory license and renewal status</li>
          <li>Labour law and contract labour compliance</li>
          <li>GST input credit and return filing review</li>
          <li>ESI, PF and statutory compliance audit</li>
          <li>Pollution board and fire NOC status</li>
        </ul>
        <p style="margin-top:16px;font-size:14px;color:var(--gray-400);">
          Emergency compliance support: <a href="tel:+919894626300" style="color:var(--navy);font-weight:600;">+91 98946 26300</a>
        </p>
      </div>
      <div>
        <?= consultation_render_result($consult_result) ?>
        <form method="post" action="<?= htmlspecialchars(site_href('/manufacturing-compliance.php')) ?>#consult">
          <?= csrf_field() ?>
          <?= contact_render_form_guards() ?>
          <input type="hidden" name="action" value="mfg_consult">
          <input type="hidden" name="source_page" value="/manufacturing-compliance.php">
          <div class="form-grid">
            <div class="field">
              <label for="mfg_name">Name</label>
              <input class="input" id="mfg_name" name="name" required />
            </div>
            <div class="field">
              <label for="mfg_mobile">Mobile</label>
              <input class="input" id="mfg_mobile" name="mobile" required />
            </div>
            <div class="field">
              <label for="mfg_email">Email</label>
              <input class="input" id="mfg_email" name="email" type="email" required />
            </div>
            <div class="field">
              <label for="mfg_org">Organisation / Factory Name</label>
              <input class="input" id="mfg_org" name="organisation" required />
            </div>
            <div class="field">
              <label for="mfg_units">Number of Factory Units</label>
              <input class="input" id="mfg_units" name="service" placeholder="1, 2, 3+" />
            </div>
            <div class="field">
              <label for="mfg_concern">Primary Compliance Concern</label>
              <input class="input" id="mfg_concern" name="preferred_time" placeholder="Factory license, GST notice, labour inspection, pollution board, ESI/PF" />
            </div>
            <div class="field full-span">
              <label for="mfg_msg">Brief Description</label>
              <textarea class="input" id="mfg_msg" name="message" required></textarea>
            </div>
            <div class="field full-span">
              <button class="btn btn-primary" type="submit">Request Compliance Review</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
