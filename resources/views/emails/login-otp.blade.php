<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Your Login OTP</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f7f7f7; padding: 30px;">
    <table style="max-width: 600px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
        <tr>
            <td style="text-align: center;">
                <h2 style="color: #333;">🔐 Login Verification</h2>
                <p style="font-size: 16px; color: #666;">Hello {{ $name }},</p>
                <p style="font-size: 16px; color: #666;">Your One-Time Password (OTP) for login is:</p>
                <h1 style="color: #2c3e50; background: #e1e1e1; display: inline-block; padding: 10px 20px; border-radius: 5px;">{{ $otp }}</h1>
                <p style="font-size: 14px; color: #999; margin-top: 20px;">This OTP is valid for 5 minutes.</p>
                <p style="font-size: 14px; color: #999;">If you didn’t request this, you can safely ignore this email.</p>
                <hr style="margin-top: 30px;">
                <p style="font-size: 12px; color: #aaa;">— The GCBS Team</p>
            </td>
        </tr>
    </table>
</body>
</html>
