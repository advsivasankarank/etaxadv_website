<?php
$page_title = "Income Tax Working Sheet AY 2026-27 | E Tax Advisors";
$page_description = "Structured working sheet for organising income and deduction inputs for income tax preparation and advisory review.";
$page_path = '/tools/tax-working-ay2026-27.php';
require_once __DIR__ . '/../includes/header.php';
?>
<main id="main-content">
  <section class="hero">
    <div class="container hero-shell">
      <div class="hero-copy">
        <div class="eyebrow">Client Working Sheet</div>
        <h1>Income Tax Working Sheet &mdash; AY 2026-27</h1>
        <p>
          Organise income and deduction inputs in one structured worksheet before advisory review.
          This tool prepares an arithmetic working summary and printable draft; it does not compute tax liability
          or substitute for professional review of the applicable Finance Act provisions.
        </p>
        <div class="hero-actions">
          <a class="btn btn-primary" href="#worksheet">Open Working Sheet</a>
          <a class="btn btn-outline" href="<?= htmlspecialchars(site_href('/contact.php#consult'), ENT_QUOTES, 'UTF-8') ?>">Request Assisted Support</a>
        </div>
      </div>
    </div>
  </section>

  <section class="section section-muted" id="worksheet">
    <div class="container" style="max-width:900px;">
      <div class="card">
        <h2>Input Summary</h2>
        <p style="font-size:14px;color:var(--gray-600);">Figures are stored only in your browser for this session and are not transmitted to the website.</p>
        <form id="tax-working-form" onsubmit="return false;">
          <div class="form-grid">
            <div class="field"><label for="assessee_name">Assessee Name</label><input class="input" id="assessee_name" type="text"></div>
            <div class="field"><label for="assessment_year">Assessment Year</label><input class="input" id="assessment_year" type="text" value="2026-27" readonly></div>
            <div class="field"><label for="income_salary">Income from Salary (INR)</label><input class="input money" id="income_salary" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="income_business">Income from Business / Profession (INR)</label><input class="input money" id="income_business" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="income_house">Income from House Property (INR)</label><input class="input money" id="income_house" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="income_capital">Income from Capital Gains (INR)</label><input class="input money" id="income_capital" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="income_other">Income from Other Sources (INR)</label><input class="input money" id="income_other" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="ded_80c">Chapter VI-A Deductions &mdash; 80C (INR)</label><input class="input money" id="ded_80c" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="ded_80d">Chapter VI-A Deductions &mdash; 80D (INR)</label><input class="input money" id="ded_80d" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="ded_other">Other Eligible Deductions (INR)</label><input class="input money" id="ded_other" type="number" min="0" step="1" value="0"></div>
            <div class="field"><label for="tcs_tds">TDS / TCS Already Credited (INR)</label><input class="input money" id="tcs_tds" type="number" min="0" step="1" value="0"></div>
            <div class="field full-span">
              <button class="btn btn-primary" type="button" id="calc-btn">Prepare Working Summary</button>
              <button class="btn btn-outline" type="button" id="print-btn" style="margin-left:8px;">Print</button>
            </div>
          </div>
        </form>
      </div>

      <div class="card" id="working-output" style="margin-top:24px;" aria-live="polite">
        <h2>Arithmetic Working Summary</h2>
        <dl id="working-result" style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:12px;">
          <div><dt>Gross Income (sum of heads)</dt><dd id="out_gross">0</dd></div>
          <div><dt>Total Deductions Entered</dt><dd id="out_ded">0</dd></div>
          <div><dt>Balance for Advisory Review</dt><dd id="out_balance">0</dd></div>
          <div><dt>TDS / TCS Credited</dt><dd id="out_tds">0</dd></div>
        </dl>
        <p style="font-size:13px;color:var(--gray-600);margin-top:16px;">
          This worksheet performs arithmetic totalling only. Statutory slab rates, rebates, surcharge, cess and
          chapter-wise deduction limits for AY 2026-27 must be verified against the applicable Finance Act and
          applied during professional review.
        </p>
      </div>
    </div>
  </section>
</main>
<script>
(function () {
  function num(id) {
    var v = parseFloat(document.getElementById(id).value);
    return isFinite(v) && v > 0 ? v : 0;
  }
  function fmt(v) {
    return 'INR ' + Math.round(v).toLocaleString('en-IN');
  }
  function calc() {
    var income = num('income_salary') + num('income_business') + num('income_house') + num('income_capital') + num('income_other');
    var ded = num('ded_80c') + num('ded_80d') + num('ded_other');
    var balance = Math.max(0, income - ded);
    document.getElementById('out_gross').textContent = fmt(income);
    document.getElementById('out_ded').textContent = fmt(ded);
    document.getElementById('out_balance').textContent = fmt(balance);
    document.getElementById('out_tds').textContent = fmt(num('tcs_tds'));
  }
  document.getElementById('calc-btn').addEventListener('click', calc);
  document.getElementById('print-btn').addEventListener('click', function () { calc(); window.print(); });
  var fields = document.querySelectorAll('.money');
  for (var i = 0; i < fields.length; i++) {
    fields[i].addEventListener('input', calc);
  }
  calc();
})();
</script>
<?php require_once __DIR__ . '/../includes/footer.php'; ?>
