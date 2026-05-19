<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;padding:24px;">
    <h1 style="color:#2D6A4F;">Your Trader Account Is Approved!</h1>

    <p>Hello {{ $user->firstname }},</p>
    <p>Your Grocly trader account has been approved. You can now log in, add products, and start selling.</p>

    <p style="margin-top:24px;font-size:12px;color:#666;">
        If you did not create this account, please ignore this email.<br>
        &copy; {{ date('Y') }} Grocly. All rights reserved.
    </p>
</body>
</html>
