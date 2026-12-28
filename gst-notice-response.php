<?php
require_once __DIR__ . '/includes/consultation-form.php';

$consult_result = consultation_handle_action('gst_notice_consult');
contact_register_form();
$page_title = "GST Notice Response & Representation | Expert Handling | E Tax Advisors";
$page_description = "Immediate professional response for GST show cause notices, demand notices, assessment orders, refund rejections and department audits. Led by K. Sivasankaran, Advocate. 500+ notices handled. Call +91 98946 26300.";
$page_path = '/gst-notice-response.php';
require_once __DIR__ . '/includes/header.php';
?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-shell">
      <div class="hero-copy">
        <div class="hero-eyebrow" style="background:rgba(166,58,54,.08);color:var(--danger);">Urgent — Notice Response Available</div>
        <h1>Received a GST notice? Delayed or incorrect response can lead to demand, penalty and litigation.</h1>
        <p>
          A GST notice — whether a show cause notice under Section 73 or 74, a demand notice, a scrutiny assessment or a refund rejection — requires a structured, documented and timely response. E Tax Advisors has handled over 500 GST notices. Our team, led by K. Sivasankaran, Advocate, provides end-to-end notice response, drafting support, record compilation and authority-facing representation.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary btn-lg" href="#consult">Send Us Your Notice — Free Review</a>
          <a class="btn btn-secondary btn-lg" href="tel:+919894626300">Call +91 98946 26300 — Immediate Response</a>
        </div>
        <div style="margin-top:16px;display:flex;flex-wrap:wrap;gap:8px;">
          <span style="font-size:12px;color:var(--gray-400);">&#9989; Same-day response for urgent notices</span>
          <span style="font-size:12px;color:var(--gray-400);">&#9989; Confidential handling of client documents</span>
          <span style="font-size:12px;color:var(--gray-400);">&#9989; Led by Advocate — not a filing clerk</span>
        </div>
      </div>
      <div class="hero-image">
        <div class="hero-image-placeholder" style="background:linear-gradient(135deg,var(--navy),#1a1a2e);">
          Urgent GST Notice Response<br/>
          <span style="font-size:14px;opacity:.6;margin-top:8px;display:block;">Call +91 98946 26300 for immediate assistance</span>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-header centered">
        <p class="section-label">GST Notice Types We Handle</p>
        <h2 class="section-title">Every GST notice type requires a specific response strategy. We cover all of them.</h2>
      </div>
      <div class="grid-3" style="gap:16px;">
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Show Cause Notice (SCN)</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">Sections 73, 74 — demand of tax not paid or short paid. Requires detailed factual response with supporting documents. Timeline: 30 days.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get SCN response support &rarr;</a>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Scrutiny Notice (ASMT-10)</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">Information mismatch or discrepancy noticed in returns. Requires reconciliation and explanation submission.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get scrutiny response support &rarr;</a>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Assessment Order (GST DRC-07)</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">Demand confirmed after assessment. Requires appeal filing within 3 months from order date.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get appeal support &rarr;</a>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Refund Rejection Notice</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">Refund claim rejected or deficient. Requires re-submission or appeal with proper documentation.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get refund support &rarr;</a>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Audit Notice</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">Department audit communication requiring records, reconciliation and personal hearing preparation.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get audit support &rarr;</a>
        </div>
        <div class="card" style="padding:24px;">
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;color:var(--navy);">Matching Mismatch (GST MIS)</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0 0 8px;">ITC mismatch, return mismatch or e-way bill mismatch notices requiring reconciliation response.</p>
          <a href="#consult" style="color:var(--navy);font-size:13px;font-weight:600;">Get mismatch support &rarr;</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section">
    <div class="container">
      <div class="section-header centered">
        <p class="section-label">Our Notice Response Process</p>
        <h2 class="section-title">Step-by-step handling from notice receipt to resolution.</h2>
      </div>
      <div class="grid-4" style="gap:20px;">
        <div class="card" style="text-align:center;padding:32px 20px;">
          <strong style="display:block;font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--navy);margin-bottom:12px;">01</strong>
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;">Notice Review</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">We review the notice, assess timeline, identify the issue and prepare a response strategy.</p>
        </div>
        <div class="card" style="text-align:center;padding:32px 20px;">
          <strong style="display:block;font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--navy);margin-bottom:12px;">02</strong>
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;">Document Compilation</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">We compile supporting records, invoices, returns, reconciliations and correspondence.</p>
        </div>
        <div class="card" style="text-align:center;padding:32px 20px;">
          <strong style="display:block;font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--navy);margin-bottom:12px;">03</strong>
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;">Response Drafting</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">We draft a detailed, evidence-backed response for your approval before submission.</p>
        </div>
        <div class="card" style="text-align:center;padding:32px 20px;">
          <strong style="display:block;font-family:var(--font-display);font-size:32px;font-weight:700;color:var(--navy);margin-bottom:12px;">04</strong>
          <h3 style="font-family:var(--font-display);font-size:16px;font-weight:700;margin:0 0 8px;">Submission &amp; Follow-up</h3>
          <p style="color:var(--gray-600);font-size:13px;line-height:1.6;margin:0;">We submit the response, track the matter and handle follow-up communications including hearings.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-alt">
    <div class="container">
      <div class="section-header centered">
        <p class="section-label">Why Choose Our Notice Response Service</p>
        <h2 class="section-title">Not all GST practitioners are equal. Here is what sets our response apart.</h2>
      </div>
      <div class="grid-3" style="gap:20px;">
        <div class="card" style="padding:28px;">
          <h3 style="font-family:var(--font-display);font-size:18px;font-weight:700;margin:0 0 8px;color:var(--navy);">Led by an Advocate</h3>
          <p style="color:var(--gray-600);font-size:14px;line-height:1.6;margin:0;">Every notice response is reviewed and approved by K. Sivasankaran, Advocate and enrolled member of the Bar Council of Tamil Nadu &amp; Puducherry.</p>
        </div>
        <div class="card" style="padding:28px;">
          <h3 style="font-family:var(--font-display);font-size:18px;font-weight:700;margin:0 0 8px;color:var(--navy);">500+ Notice Responses</h3>
          <p style="color:var(--gray-600);font-size:14px;line-height:1.6;margin:0;">Our practice has handled over 500 GST notices across SCN, scrutiny, assessment, audit, refund and mismatch categories.</p>
        </div>
        <div class="card" style="padding:28px;">
          <h3 style="font-family:var(--font-display);font-size:18px;font-weight:700;margin:0 0 8px;color:var(--navy);">Initial Notice Review</h3>
          <p style="color:var(--gray-600);font-size:14px;line-height:1.6;margin:0;">We provide an initial assessment and response strategy.</p>
        </div>
      </div>
    </div>
  </section>

  <section class="section" id="consult">
    <div class="container consult-shell">
      <div class="consult-info">
        <h3>Submit your GST notice for free review.</h3>
        <p>Share your notice details. Our team will review the notice, assess the timeline and provide a response plan after review. No commitment required.</p>
        <ul>
          <li>Show cause notice under Section 73 or 74</li>
          <li>Scrutiny assessment notice (ASMT-10)</li>
          <li>Assessment order or demand notice</li>
          <li>Refund rejection or deficiency memo</li>
          <li>Department audit or inspection notice</li>
          <li>ITC mismatch, e-way bill or return mismatch notice</li>
        </ul>
        <p style="margin-top:16px;font-size:15px;font-weight:600;color:var(--navy);">
          Urgent? Call now for immediate assistance: <a href="tel:+919894626300" style="color:var(--navy);text-decoration:underline;">+91 98946 26300</a>
        </p>
      </div>
      <div>
        <?= consultation_render_result($consult_result) ?>
        <form method="post" action="<?= htmlspecialchars(site_href('/gst-notice-response.php')) ?>#consult">
          <?= csrf_field() ?>
          <?= contact_render_form_guards() ?>
          <input type="hidden" name="action" value="gst_notice_consult">
          <input type="hidden" name="source_page" value="/gst-notice-response.php">
          <div class="form-grid">
            <div class="field">
              <label for="gn_name">Name</label>
              <input class="input" id="gn_name" name="name" required />
            </div>
            <div class="field">
              <label for="gn_mobile">Mobile</label>
              <input class="input" id="gn_mobile" name="mobile" required />
            </div>
            <div class="field">
              <label for="gn_email">Email</label>
              <input class="input" id="gn_email" name="email" type="email" required />
            </div>
            <div class="field">
              <label for="gn_gstin">GSTIN (if available)</label>
              <input class="input" id="gn_gstin" name="organisation" placeholder="15-character GST registration number" />
            </div>
            <div class="field">
              <label for="gn_notice">Notice Type</label>
              <input class="input" id="gn_notice" name="service" placeholder="SCN, scrutiny, assessment, audit, refund, mismatch" required />
            </div>
            <div class="field">
              <label for="gn_deadline">Notice Date / Deadline</label>
              <input class="input" id="gn_deadline" name="preferred_time" placeholder="Date received and response due date" />
            </div>
            <div class="field full-span">
              <label for="gn_msg">Brief Description of Notice</label>
              <textarea class="input" id="gn_msg" name="message" placeholder="Describe what the notice is about, the amount involved (if any), and any deadline concerns." required></textarea>
            </div>
            <div class="field full-span">
              <button class="btn btn-primary" type="submit">Get Free Notice Review</button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </section>
</main>
<?php require_once __DIR__ . '/includes/footer.php'; ?>
