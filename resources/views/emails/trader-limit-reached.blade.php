<!DOCTYPE html>
<html>
<head><meta charset="utf-8"></head>
<body style="font-family:sans-serif;padding:24px;">
    <h1 style="color:#2D6A4F;">Thank you, {{ $user->firstname }}!</h1>

    <p>We appreciate your interest in joining Grocly as a trader.</p>

    <p>Unfortunately, our platform has currently reached the maximum capacity of <strong>5 traders</strong>. Your application has been noted, and we will contact you as soon as a spot becomes available.</p>

    <p style="margin-top:24px;font-size:12px;color:#666;">
        If you have any questions, please contact us at groclyeccomerce@gmail.com.<br>
        &copy; {{ date('Y') }} Grocly. All rights reserved.
    </p>
</body>
</html>
