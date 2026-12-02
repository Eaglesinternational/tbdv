<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<style>
  body { font-family: Arial, sans-serif; background:#f4f6f9; margin:0; padding:0; }
  .wrap { max-width:600px; margin:30px auto; background:#fff; border-radius:8px; overflow:hidden; box-shadow:0 2px 8px rgba(0,0,0,.08); }
  .header { background:#1a3c6e; color:#fff; padding:24px 32px; }
  .header h1 { margin:0; font-size:20px; }
  .header p { margin:4px 0 0; font-size:13px; opacity:.8; }
  .body { padding:28px 32px; color:#333; line-height:1.6; }
  .body h2 { color:#1a3c6e; margin-top:0; }
  .btn { display:inline-block; background:#1a3c6e; color:#fff !important; padding:10px 24px; border-radius:6px; text-decoration:none; font-weight:bold; margin-top:16px; }
  .footer { background:#f4f6f9; padding:16px 32px; font-size:12px; color:#888; text-align:center; }
  .badge { display:inline-block; padding:3px 10px; border-radius:20px; font-size:12px; font-weight:bold; }
  .badge-success { background:#d1fae5; color:#065f46; }
  .badge-danger  { background:#fee2e2; color:#991b1b; }
  .badge-warning { background:#fef3c7; color:#92400e; }
  table.info { width:100%; border-collapse:collapse; margin:16px 0; }
  table.info td { padding:8px 12px; border-bottom:1px solid #f0f0f0; font-size:14px; }
  table.info td:first-child { color:#666; width:40%; }
  table.info td:last-child { font-weight:600; }
</style>
</head>
<body>
<div class="wrap">
  <div class="header">
    <h1>🎓 Tonybede Destiny Builders Venture</h1>
    <p>Your trusted tutoring platform</p>
  </div>
  <div class="body">
    @yield('email_body')
  </div>
  <div class="footer">
    &copy; {{ date('Y') }} Tonybede Destiny Builders Venture &bull; This is an automated message, please do not reply.
  </div>
</div>
</body>
</html>
