<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;padding:24px;">
    <h1 style="color:#2D6A4F;">Welcome to Grocly, {{ $user->firstname }}!</h1>

    @if($isTrader)
        <p>Your trader application has been received and is pending review. We'll notify you once your account is verified.</p>
        <p>In the meantime, feel free to explore the platform.</p>
    @else
        <p>Your account has been created successfully. You can now browse products, add items to your basket, and place orders.</p>
    @endif

    <p style="margin-top:24px;font-size:12px;color:#666;">
        If you did not create this account, please ignore this email.<br>
        &copy; {{ date('Y') }} Grocly. All rights reserved.
    </p>
</body>
</html>
