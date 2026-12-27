<?php
$page_title = "Fintech & Compliance Tools - E Tax Advisors Private Limited";
$page_description = "Technology-enabled tools by E Tax Advisors that automate routine accounting, GST, TDS and tax workflows for businesses, practitioners and compliance teams across India.";
$page_path = '/fintech-tools.php';
$extra_css = site_href('/assets/css/fintech-tools.css');
$extra_head = '<script defer src="' . htmlspecialchars(site_href('/assets/js/fintech-tools.js')) . '"></script>';

function fts_wa_link(string $tool): string {
  $message = 'Hello E Tax Advisors, I would like to request a trial / demo of ' . $tool . '.';
  return 'https://wa.me/919500601119?text=' . rawurlencode($message);
}

$fts_tools = [
  [
    'slug' => 'e-bal',
    'title' => 'e-Bal',
    'category' => 'Financial Reporting',
    'status' => 'Live on Web',
    'status_live' => true,
    'value' => 'Preparation of Schedule III compliant financial statements under the Companies Act, 2013.',
    'audience' => 'CA/Tax Practitioners & Accounting Teams',
    'highlights' => [
      'Auto-maps trial balances into Schedule III formats',
      'Generates auditable financial statements in minutes',
      'Reduces manual copy-paste across Excel working sheets',
    ],
    'steps' => [
      'Upload or import your trial balance and master data',
      'Map ledger heads to Schedule III compilations once and reuse',
      'Review, validate and export the prepared financial statements',
    ],
    'image' => '',
    'screenshot_file' => 'assets/e-bal.png',
    'product_url' => '',
  ],
  [
    'slug' => 'e-tds-qc',
    'title' => 'e-TDS QC Tool',
    'category' => 'TDS / Income Tax',
    'status' => 'Coming Soon',
    'status_live' => false,
    'value' => 'Validate Excel, PDF and scanned TDS data, identify errors, rectify inconsistencies, and generate clean Excel outputs.',
    'audience' => 'CA/Tax Practitioners & Accounting Teams',
    'highlights' => [
      'Checks TDS data across Excel, PDF and scanned sources',
      'Flags mismatches, duplicates and missing details in one view',
      'Exports rectified, filing-ready Excel workbooks',
    ],
    'steps' => [
      'Upload TDS statements, challans or scanned source files',
      'Run automated validation to surface inconsistencies',
      'Review flagged items and download the corrected Excel output',
    ],
    'image' => '',
    'screenshot_file' => 'assets/e-tds-qc.png',
    'product_url' => '/fintech/etds-qc/',
  ],
  [
    'slug' => 'e-kanakan',
    'title' => 'e-Kanakan',
    'category' => 'Tally / Bookkeeping',
    'status' => 'In Development',
    'status_live' => false,
    'value' => 'Convert accounting data into structured bookkeeping workflows.',
    'audience' => 'SMEs & Business Owners, Accounting Teams',
    'highlights' => [
      'Structures raw vouchers into consistent ledger entries',
      'Keeps books aligned with GST and income tax needs',
      'Cuts repetitive data entry across accounting periods',
    ],
    'steps' => [
      'Feed in transaction data or accounting exports',
      'Apply rule-based classification to ledgers and vouchers',
      'Review structured books and export for compliance filing',
    ],
    'image' => '/assets/img/ekanakan.png',
    'screenshot_file' => 'assets/img/ekanakan.png',
    'product_url' => '/ekanakan.php',
  ],
  [
    'slug' => 'salpro',
    'title' => 'SalPro',
    'category' => 'Income Tax / Payroll',
    'status' => 'In Development',
    'status_live' => false,
    'value' => 'Employee salary declaration and tax planning platform.',
    'audience' => 'HR & Payroll Teams, SMEs & Business Owners',
    'highlights' => [
      'Collects employee investment declarations in one place',
      'Calculates TDS projections before payroll is finalised',
      'Produces structured salary tax planning working sheets',
    ],
    'steps' => [
      'Set up employee salary components and declaration forms',
      'Review automated tax and TDS projections per employee',
      'Export payroll-ready working sheets for processing',
    ],
    'image' => '',
    'screenshot_file' => 'assets/salpro.png',
    'product_url' => '/salpro.php',
  ],
  [
    'slug' => 'e-hr',
    'title' => 'e-HR',
    'category' => 'Labour Law / Compliance',
    'status' => 'In Development',
    'status_live' => false,
    'value' => 'Manage employee lifecycle, HR records and labour law compliance.',
    'audience' => 'Office Compliance Staff & HR Teams',
    'highlights' => [
      'Maintains employee records and statutory registers together',
      'Tracks due dates for labour law returns and filings',
      'Keeps onboarding, attendance and compliance data connected',
    ],
    'steps' => [
      'Record employee lifecycle and statutory details centrally',
      'Get reminders for applicable returns and compliance dates',
      'Generate register and filing summaries on demand',
    ],
    'image' => '',
    'screenshot_file' => 'assets/e-hr.png',
    'product_url' => '/e-hr.php',
  ],
  [
    'slug' => 'e-pani',
    'title' => 'e-Pani',
    'category' => 'Office Workflow',
    'status' => 'In Development',
    'status_live' => false,
    'value' => 'Manage service orders, tasks, reminders, documents and workflow management.',
    'audience' => 'Office Compliance Staff & Operations Teams',
    'highlights' => [
      'Tracks service orders and assigned tasks in one dashboard',
      'Sends timely reminders for pending deliverables',
      'Keeps client documents linked to each workflow',
    ],
    'steps' => [
      'Create service orders and assign owners with due dates',
      'Track progress, reminders and document attachments',
      'Close tasks with a complete, reviewable activity trail',
    ],
    'image' => '',
    'screenshot_file' => 'assets/e-pani.png',
    'product_url' => '/e-pani.php',
  ],
  [
    'slug' => 'etax-academy',
    'title' => 'E Tax Academy',
    'category' => 'Professional Learning',
    'status' => 'In Development',
    'status_live' => false,
    'value' => 'Training, certification and professional skill development.',
    'audience' => 'CA/Tax Practitioners & Accounting Teams',
    'highlights' => [
      'Practitioner-led modules on tax and compliance workflows',
      'Structured learning paths for teams and individuals',
      'Tracks course progress and completion records',
    ],
    'steps' => [
      'Choose a role-based tax or compliance learning track',
      'Work through practical lessons and case-based examples',
      'Track progress and access completion records',
    ],
    'image' => '',
    'screenshot_file' => 'assets/etax-academy.png',
    'product_url' => '/etax-academy.php',
  ],
];

require_once __DIR__ . '/includes/header.php';
?>

<main id="main-content">

  <!-- 1. SHOWCASE HERO -->
  <section class="fts-hero">
    <div class="container fts-hero-shell">
      <p class="section-label">Fintech Tools</p>
      <h1>Fintech &amp; Compliance Tools</h1>
      <p class="fts-hero-intro">Practical tools that automate routine accounting, GST, and tax workflows to save hours every month.</p>
      <div class="fts-hero-actions">
        <a class="btn btn-primary btn-lg" href="<?= htmlspecialchars(fts_wa_link('Fintech Tools (Free Demo)')) ?>" target="_blank" rel="noopener noreferrer">Request a Free Demo</a>
        <a class="btn btn-outline btn-lg" href="#tools-showcase">Explore Tools</a>
      </div>
    </div>
  </section>

  <!-- 2. TOOLS SHOWCASE GRID -->
  <section class="section" id="tools-showcase">
    <div class="container">
      <div class="section-header centered">
        <p class="section-label">Our Toolset</p>
        <h2 class="section-title">Built for the way Indian tax and compliance teams actually work</h2>
      </div>

      <div class="fts-grid">
        <?php foreach ($fts_tools as $tool): ?>
          <?php
            $demo_link = $tool['slug'] === 'e-bal'
              ? 'https://ebal.etaxadv.com/demo_request.php'
              : fts_wa_link($tool['title']);
          ?>
          <article class="fts-card" id="tool-<?= htmlspecialchars($tool['slug']) ?>">
            <button
              class="fts-preview"
              type="button"
              aria-label="Preview <?= htmlspecialchars($tool['title']) ?> screenshot"
              data-fts-image="<?= htmlspecialchars($tool['image']) ?>"
              data-fts-filename="<?= htmlspecialchars($tool['screenshot_file']) ?>"
            >
              <?php if ($tool['image'] !== ''): ?>
                <!-- Replace with screenshot: <?= htmlspecialchars($tool['screenshot_file']) ?> -->
                <img class="fts-preview-media" src="<?= htmlspecialchars(site_href($tool['image'])) ?>" alt="<?= htmlspecialchars($tool['title']) ?> interface screenshot" loading="lazy" />
              <?php else: ?>
                <!-- Replace with screenshot: <?= htmlspecialchars($tool['screenshot_file']) ?> -->
                <span class="fts-preview-media fts-preview-frame">
                  <span class="fts-preview-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8M12 18v3"/></svg>
                  </span>
                  <span class="fts-preview-label"><?= htmlspecialchars($tool['title']) ?></span>
                  <span class="fts-preview-hint">Screenshot preview coming soon</span>
                </span>
              <?php endif; ?>
              <span class="fts-preview-badge">Click to preview</span>
            </button>

            <div class="fts-card-body">
              <div class="fts-card-top">
                <span class="fts-category"><?= htmlspecialchars($tool['category']) ?></span>
                <span class="fts-status<?= $tool['status_live'] ? ' fts-status--live' : '' ?>"><?= htmlspecialchars($tool['status']) ?></span>
              </div>
              <h3><?= htmlspecialchars($tool['title']) ?></h3>
              <p class="fts-value"><?= htmlspecialchars($tool['value']) ?></p>
              <div class="fts-audience"><span class="fts-audience-label">Saves time for:</span> <?= htmlspecialchars($tool['audience']) ?></div>
              <ul class="fts-highlights">
                <?php foreach ($tool['highlights'] as $highlight): ?>
                  <li><?= htmlspecialchars($highlight) ?></li>
                <?php endforeach; ?>
              </ul>
              <div class="fts-card-actions">
                <a
                  class="btn btn-primary"
                  href="<?= htmlspecialchars($demo_link) ?>"
                  target="_blank" rel="noopener noreferrer"
                >Request Trial / Demo</a>
                <button
                  class="btn btn-outline"
                  type="button"
                  data-fts-how="<?= htmlspecialchars($tool['slug']) ?>"
                  data-fts-steps="<?= htmlspecialchars(implode('|', $tool['steps'])) ?>"
                  data-fts-product="<?= htmlspecialchars($tool['slug'] === 'e-bal' ? 'https://ebal.etaxadv.com' : site_href($tool['product_url'])) ?>"
                >See How It Works</button>
              </div>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- 3. WHY OUR TOOLS WORK -->
  <section class="section section-alt">
    <div class="container">
      <div class="section-header centered">
        <p class="section-label">Why Our Tools Work</p>
        <h2 class="section-title">Designed around real compliance work, not generic templates</h2>
      </div>
      <div class="fts-why-grid">
        <div class="fts-why-item">
          <h3>Built by Practitioners</h3>
          <p>Each workflow reflects real tax, accounting and compliance tasks handled by our team for clients across India.</p>
        </div>
        <div class="fts-why-item">
          <h3>Ready for Indian Statutory Formats</h3>
          <p>Outputs are designed around Tally, GST, TDS and Income Tax requirements so working files stay filing-ready.</p>
        </div>
        <div class="fts-why-item">
          <h3>Guided Onboarding &amp; Support</h3>
          <p>We set up the tool with your data formats and stay available to help your team use it confidently.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- 4. BOTTOM CONVERSION BAND -->
  <section class="cta-band fts-cta">
    <div class="container">
      <h2>Want to see a tool in action?</h2>
      <p>Book a 10-minute live walkthrough or tell us about a custom workflow you want automated for your team.</p>
      <div class="cta-contact-links">
        <a class="btn btn-gold btn-lg" href="<?= htmlspecialchars(site_href('/contact.php')) ?>">Book a Live Demo</a>
        <a class="btn btn-primary btn-lg" href="https://wa.me/919500601119" target="_blank" rel="noopener">WhatsApp Us</a>
      </div>
    </div>
  </section>

</main>

<!-- See How It Works modal -->
<div class="fts-modal" id="ftsHowModal" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="ftsHowTitle">
  <div class="fts-modal-panel">
    <button class="fts-modal-close" type="button" aria-label="Close">&times;</button>
    <p class="fts-modal-kicker">How It Works</p>
    <h3 id="ftsHowTitle">Tool workflow</h3>
    <p id="ftsHowIntro"></p>
    <p class="fts-audience" id="ftsHowAudience"></p>
    <ol class="fts-modal-steps" id="ftsHowSteps"></ol>
    <div class="fts-modal-actions" id="ftsHowActions"></div>
  </div>
</div>

<!-- Screenshot lightbox modal -->
<div class="fts-modal" id="ftsLightbox" role="dialog" aria-modal="true" aria-hidden="true" aria-labelledby="ftsLightboxTitle">
  <div class="fts-modal-panel">
    <button class="fts-modal-close" type="button" aria-label="Close">&times;</button>
    <p class="fts-modal-kicker">Visual Preview</p>
    <h3 id="ftsLightboxTitle">Screenshot preview</h3>
    <div class="fts-modal-preview" id="ftsLightboxTarget"></div>
    <p class="fts-modal-caption" id="ftsLightboxCaption"></p>
    <div class="fts-modal-actions">
      <a class="btn btn-primary" href="https://wa.me/919500601119?text=Request%20a%20screenshot%20preview" target="_blank" rel="noopener noreferrer">Request a Preview</a>
    </div>
  </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
