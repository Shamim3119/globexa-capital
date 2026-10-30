<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login Verification</title>
</head>

<body style="font-family:Arial,sans-serif;background:#f5f5f5;padding:30px;">

    <div style="
        max-width:500px;
        margin:auto;
        background:#ffffff;
        padding:30px;
        border-radius:10px;
        text-align:center;
    ">

        <h2 style="color:#0d6efd;">
            Globexa Capital
        </h2>

        <h3>
            Admin Login Verification
        </h3>

        <p>
            Use the following verification code to complete your admin login.
        </p>

        <div style="
            font-size:32px;
            font-weight:bold;
            letter-spacing:8px;
            background:#f1f5f9;
            padding:20px;
            border-radius:8px;
            margin:25px 0;
        ">
            {{ $otp }}
        </div>

        <p>
            This code will expire in <strong>10 minutes</strong>.
        </p>

        <p style="color:#777;font-size:13px;">
            If you did not attempt to log in, please secure your account.
        </p>

    </div>

</body>
</html>