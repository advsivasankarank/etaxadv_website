<?php
require __DIR__ . '/../config.php';
require_once __DIR__ . '/../../includes/testimonials.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  header('Allow: POST');
  http_response_code(405);
  exit('Invalid logout request.');
}
if (!testimonial_verify_csrf($_POST['_csrf'] ?? null)) {
  http_response_code(403);
  exit('Invalid logout request.');
}

session_unset();
session_destroy();
header('Location: ' . app_href('/testimonial/admin/login.php'));
exit;
