<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:'Segoe UI',Arial,sans-serif;padding:0;margin:0;background:#f4f4f4;">
  <div style="max-width:600px;margin:30px auto;background:#fff;border-radius:12px;overflow:hidden;box-shadow:0 4px 20px rgba(0,0,0,0.08);">

    <div style="background:#1d4ed8;padding:30px 40px;text-align:center;">
      <h1 style="color:#fff;margin:0;font-size:22px;">Thank You for Contacting Us</h1>
    </div>

    <div style="padding:30px 40px;">
      <p style="font-size:15px;color:#374151;">Hi {{ $data['name'] }},</p>
      <p style="font-size:15px;color:#374151;">We've received your message and will get back to you within 24 hours.</p>

      <div style="background:#f8fafc;border-radius:8px;padding:20px;margin:20px 0;">
        <p style="margin:0 0 8px;font-size:12px;color:#6b7280;text-transform:uppercase;letter-spacing:0.5px;">Your Message</p>
        <p style="margin:0 0 4px;font-size:14px;font-weight:700;">Subject: {{ $data['subject'] }}</p>
        <p style="margin:0;font-size:14px;color:#374151;">{{ $data['message'] }}</p>
      </div>

      <p style="font-size:13px;color:#6b7280;margin-top:24px;">
        If you did not submit this form, please ignore this email.
      </p>
    </div>

    <div style="background:#0f172a;padding:20px;text-align:center;">
      <p style="margin:0;font-size:11px;color:#94a3b8;">&copy; {{ date('Y') }} Grocly. All rights reserved.</p>
    </div>

  </div>
</body>
</html>
