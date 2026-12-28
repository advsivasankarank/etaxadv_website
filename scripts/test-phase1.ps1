param(
  [Parameter(Mandatory=$true)][string]$MailCapture,
  [int]$Port = 8087
)
$ErrorActionPreference = 'Stop'
$base = "http://127.0.0.1:$Port"
function Assert($condition, [string]$description) {
  if (-not $condition) { throw $description }
}
function Get-Token($response, $name = '_csrf') {
  $match = [regex]::Match($response.Content, "name=`"$name`" value=`"([^`"]+)`"")
  Assert $match.Success "Missing form token $name"
  return $match.Groups[1].Value
}
function Fetch($path, $session, $body = $null) {
  $options = @{ Uri = "$base$path"; UseBasicParsing = $true; WebSession = $session }
  if ($null -ne $body) { $options.Method = 'POST'; $options.Body = $body }
  Invoke-WebRequest @options
}
$public = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$staff = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$bo = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$moderator = New-Object Microsoft.PowerShell.Commands.WebRequestSession
$routes = @(
  'contact', 'gst-notice-response', 'income-tax-notice-response', 'labour-law-hr-compliance',
  'litigation-representation', 'manufacturing-compliance', 'trust-ngo-advisory',
  'gst-consultant-chennai', 'gst-consultant-puducherry', 'income-tax-consultant-chennai',
  'income-tax-consultant-puducherry', 'labour-law-compliance', 'tds-return-filing',
  'roc-company-compliance', 'project-report-cma', 'trust-society-registration',
  'salpro', 'e-hr', 'e-pani', 'etax-academy', 'team'
)
$null = Fetch '/contact.php' $public
Start-Sleep -Seconds 3
$refs = @()
foreach ($route in $routes) {
  $page = Fetch "/$route.php" $public
  $action = [regex]::Match($page.Content, 'name="action" value="([^"]+)"').Groups[1].Value
  Assert ($action -ne '') "$route has no form action"
  $fixedService = [regex]::Match($page.Content, 'type="hidden" name="service" value="([^"]+)"').Groups[1].Value
  $service = if ($fixedService) { [Net.WebUtility]::HtmlDecode($fixedService) } else { 'Accounting & Bookkeeping' }
  $body = @{
    action=$action; _csrf=(Get-Token $page); name='Synthetic Client'; mobile='9999900123'
    email="$route@example.test"; service=$service; message='Synthetic workflow test'; consent='1'
  }
  if ($route -eq 'contact') {
    $body.consultation_mode='Online Consultation'
    $body.preferred_date='2027-01-15'
    $body.preferred_time='10:30'
    Assert ($page.Headers['Content-Security-Policy'] -match 'frame-src ''self'' https://www.google.com/maps/embed') 'Map CSP missing'
    Assert ($page.Content -match 'iframe title="E Tax Advisors office location on Google Maps"') 'Map embed missing'
    foreach ($invalid in @(@{_csrf='invalid'}, @{consent=''}, @{website='spam'}, @{mobile='+++++'})) {
      $negative = $body.Clone()
      foreach ($key in $invalid.Keys) { $negative[$key] = $invalid[$key] }
      Assert ((Fetch "/$route.php" $public $negative).Content -match 'class="alert err"') 'Invalid consultation was not rejected'
    }
  }
  $response = Fetch "/$route.php" $public $body
  $reference = [regex]::Match($response.Content,'Reference: (ETA-\d{8}-[A-F0-9]{6})').Groups[1].Value
  Assert ($reference -ne '') "$route did not confirm submission"
  $refs += $reference
}
Assert (($refs | Sort-Object -Unique).Count -eq $routes.Count) 'Duplicate enquiry reference'
"PASS: $($routes.Count) consultation routes, unique references, validation, CSRF, honeypot and consent"

$page = Fetch '/admin/login.php' $staff
$login = @{_csrf=(Get-Token $page); email='admin@example.test'; password='Synthetic-Admin-2027'}
Assert ((Fetch '/admin/login.php' $staff @{email=$login.email;password=$login.password;_csrf='bad'}).Content -match 'Security validation failed') 'Admin CSRF rejection'
$dashboard = Fetch '/admin/login.php' $staff $login
Assert ($dashboard.Content -match [regex]::Escape($refs[0])) 'Enquiry absent from admin dashboard'
$row = [regex]::Match($dashboard.Content, '(?s)<tr[^>]*>(?:(?!</tr>).)*' + [regex]::Escape($refs[0]) + '(?:(?!</tr>).)*</tr>')
$id = [regex]::Match($row.Value, 'name="id" value="(\d+)"').Groups[1].Value
Assert ($id -ne '') 'Missing workflow ID'
$workflow = @{update_status='1'; id=$id; status='appointment_fixed'; appointment_mode_actual='Online'
  appointment_date='2027-01-15'; appointment_time='10:30'; meeting_platform='Google Meet'; _csrf='bad'}
Assert ((Fetch '/admin/enquiries.php' $staff $workflow).Content -match 'Security validation failed') 'Update without CSRF accepted'
$workflow._csrf = Get-Token $dashboard
Assert ((Fetch '/admin/enquiries.php' $staff $workflow).Content -match 'Workflow updated successfully') 'Appointment update failed'
$workflow.status='converted'
$workflow.service_order_no='TEST-ORDER'
$workflow.service_finalized='Synthetic bookkeeping'
$workflow.estimated_fees='100'
$workflow.assigned_to='Synthetic BO'
$workflow.expected_start_date='2027-01-16'
Assert ((Fetch '/admin/enquiries.php' $staff $workflow).Content -match 'Workflow updated successfully') 'Conversion update failed'
$csv = (Fetch '/admin/enquiries.php?export=1' $staff).Content | ConvertFrom-Csv
$appointment = $csv | Where-Object { $_.'Enquiry Ref' -eq $refs[0] }
Assert ($appointment.Status -eq 'converted' -and $appointment.'Appointment Date' -eq '2027-01-15' -and $appointment.'Service Order No' -eq 'TEST-ORDER') 'Workflow CSV reconciliation failed'
Assert ((Fetch '/admin/enquiries.php?logout=1' $staff).Content -match 'Consultation Workflow') 'GET logged out staff'

$page = Fetch '/client-support.php' $public
$ticketBody=@{_csrf=(Get-Token $page); category='Feedback';priority='Normal';name='Synthetic Client'
  mobile='9999900123';email='support-client@example.test';subject='Synthetic Support';message='Synthetic ticket';consent='1'}
$response=Fetch '/support/submit.php' $public $ticketBody
$ticket=[regex]::Match($response.Content,'Ticket ID: <strong>(ETA-\d{8}-[A-F0-9]{6})').Groups[1].Value
Assert ($ticket -ne '') 'Ticket submission failed'
$page=Fetch '/support/status.php' $public
$lookup=@{_csrf=(Get-Token $page);ticket_id=$ticket;mobile='9999900124'}
Assert ((Fetch '/support/status.php' $public $lookup).Content -match 'No matching ticket found') 'Incorrect mobile disclosed ticket'
$lookup.mobile='+91 9999900123'
Assert ((Fetch '/support/status.php' $public $lookup).Content -match '<strong>Status:</strong> Open') 'Ticket track failed'
$page=Fetch '/admin/support-tickets.php' $staff
Assert ($page.Content -match 'Synthetic Support') 'Ticket missing in staff view'
$updated=Fetch '/admin/support-tickets.php' $staff @{_csrf=(Get-Token $page);ticket_id=$ticket;status='resolved'}
Assert ($updated.Content -match 'Ticket status saved') 'Staff ticket update failed'
Assert ((Fetch '/support/status.php' $public $lookup).Content -match '<strong>Status:</strong> Resolved') 'Public status did not reflect staff update'
"PASS: support submission, status lookup, wrong mobile rejection and staff resolution; appointment and conversion export"

$page=Fetch '/admin/login.php' $bo
$page=Fetch '/admin/login.php' $bo @{_csrf=(Get-Token $page);email='bo@example.test';password='Synthetic-Office-2027'}
Assert ($page.Content -match 'Consultation Workflow') 'BO login failed'
Assert ((Fetch '/admin/password_management.php' $bo).Content -match 'Consultation Workflow') 'BO reached admin-only settings'
$page=Fetch '/admin/password_management.php' $staff
$setup=Fetch '/admin/password_management.php' $staff @{
  _csrf=(Get-Token $page);action='create_user';new_user_name='Synthetic New Staff'
  new_user_email='new-bo@example.test';new_user_role='bo'
}
Assert ($setup.Content -match 'User created successfully') 'Admin could not create a BO account'
$page=Fetch '/admin/enquiries.php' $staff @{_csrf=$workflow._csrf;logout='1'}
Assert ($page.Content -match 'Enquiries Login') 'Staff POST logout failed'
$page=Fetch '/admin/forgot_password.php' $staff
$response=Fetch '/admin/forgot_password.php' $staff @{_csrf=(Get-Token $page);email='admin@example.test'}
Assert ($response.Content -match 'If the email exists') 'Reset request failed'
$mail = @(Get-Content $MailCapture | ForEach-Object { $_ | ConvertFrom-Json })
$reset = $mail | Where-Object { $_.to -eq 'admin@example.test' -and $_.subject -match 'Reset' } | Select-Object -Last 1
$link = [regex]::Match($reset.body, 'http://127\.0\.0\.1:\d+(/admin/reset_password\.php\?token=([a-f0-9]{64}))')
Assert $link.Success 'Reset mail capture missing canonical link'
$page = Fetch $link.Groups[1].Value $staff
$resetBody=@{_csrf=(Get-Token $page);token=$link.Groups[2].Value;password='Synthetic-Reset-2027';confirm_password='Synthetic-Reset-2027'}
Assert ((Fetch '/admin/reset_password.php' $staff $resetBody).Content -match 'Password set successfully') 'Password reset failed'
Assert ((Fetch '/admin/reset_password.php' $staff $resetBody).Content -match 'invalid or has expired') 'Reset token can be reused'
$page=Fetch '/admin/login.php' $staff
Assert ((Fetch '/admin/login.php' $staff @{_csrf=(Get-Token $page);email='admin@example.test';password=$resetBody.password}).Content -match 'Consultation Workflow') 'Reset password failed to sign in'
$page=Fetch '/testimonial/admin/login.php' $moderator
$page=Fetch '/testimonial/admin/login.php' $moderator @{csrf_token=(Get-Token $page 'csrf_token');username='synthetic_moderator';password='Synthetic-Moderator-2027'}
Assert ($page.Content -match 'Testimonial Management') 'Moderation login failed'
Assert ((Fetch '/testimonial/admin/logout.php' $moderator @{_csrf=(Get-Token $page)}).Content -match 'Testimonial Admin Login') 'Moderation logout failed'
Assert (@($mail | Where-Object { $_.subject -match 'New Enquiry ETA-' }).Count -ge $routes.Count) 'Enquiry mail capture count mismatch'
Assert (@($mail | Where-Object { $_.subject -match [regex]::Escape($ticket) }).Count -eq 2) 'Ticket mail capture count mismatch'
"PASS: staff roles, POST logout, reset mail and single-use token, moderation login/logout and notification capture"

foreach ($url in @('/support/data/enquiries.json','/support/config.php','/storage/support-auth/users.json','/.git/config','/migrations/001_enquiry_import.sql')) {
  $denied = $false
  try { $null = Fetch $url $public } catch { $denied = [int]$_.Exception.Response.StatusCode -eq 404 }
  Assert $denied "Protected path was served: $url"
}
foreach ($url in @('/favicon.ico','/apple-touch-icon.png','/assets/img/og-image.jpg','/assets/img/ks-monogram.jpg','/assets/img/sm-monogram.jpg','/tools/tax-working-ay2026-27.php','/fintech-tools.php','/fintech/etds-qc/','/about.php','/team/ks-sivasankaran.php')) {
  Assert ((Fetch $url $public).StatusCode -eq 200) "Broken local URI: $url"
}
"PASS: protected local paths, brand assets, worksheet and fintech entry points"
