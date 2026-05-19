<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome to My Dashboard</title>
</head>
<body style="margin: 0; padding: 0; background-color: #0f172a; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; color: #cbd5e1; -webkit-font-smoothing: antialiased;">

    <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" width="100%" style="max-width: 600px; margin: 40px auto; background-color: #020617; border: 1px solid #1e293b; border-radius: 16px; overflow: hidden; box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3);">
        
        <tr>
            <td height="3" style="background: linear-gradient(to right, #4f46e5, #6366f1, #4f46e5);"></td>
        </tr>

        <tr>
            <td style="padding: 40px 40px 20px 40px; text-align: center;">
                <span style="font-size: 12px; font-weight: 700; tracking-style: uppercase; letter-spacing: 0.15em; color: #818cf8; text-transform: uppercase;">
                    MY DASHBOARD
                </span>
            </td>
        </tr>

        <tr>
            <td style="padding: 20px 40px 40px 40px;">
                <h1 style="color: #ffffff; font-size: 26px; font-weight: 800; margin: 0 0 16px 0; text-align: center; tracking-style: tight;">
                    Welcome, {{ $user->name }}! 🎉
                </h1>
                
                <p style="font-size: 15px; line-height: 24px; color: #94a3b8; margin: 0 0 24px 0; text-align: center;">
                    Your account has been created successfully. We're absolutely thrilled to have you on board! Get ready to explore your powerful new analytics dashboard.
                </p>

                <table role="presentation" cellspacing="0" cellpadding="0" border="0" align="center" style="margin: 30px auto;">
                    <tr>
                        <td align="center" style="border-radius: 12px; background-color: #4f46e5;">
                            <a href="{{ url('/dashboard') }}" target="_blank" style="border: 1px solid #4f46e5; border-radius: 12px; color: #ffffff; display: inline-block; font-size: 14px; font-weight: 600; padding: 12px 32px; text-decoration: none; transition: background-color 0.2s ease;">
                                Go to Your Dashboard
                            </a>
                        </td>
                    </tr>
                </table>

                <hr style="border: 0; border-top: 1px solid #1e293b; margin: 32px 0;">

                <p style="font-size: 13px; font-weight: 600; color: #cbd5e1; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 12px 0;">
                    What's next?
                </p>
                <ul style="margin: 0; padding-left: 20px; font-size: 14px; color: #94a3b8; line-height: 22px;">
                    <li style="margin-bottom: 8px;">Complete your account profile details.</li>
                    <li style="margin-bottom: 8px;">Check out the <a href="#" style="color: #818cf8; text-decoration: none;">Analytics tab</a> to track your activities.</li>
                    <li style="margin-bottom: 0;">Set up security preferences in Settings.</li>
                </ul>
            </td>
        </tr>

        <tr>
            <td style="padding: 30px 40px; background-color: #090d16; border-top: 1px solid #1e293b; text-align: center;">
                <p style="font-size: 12px; color: #64748b; margin: 0 0 8px 0;">
                    You received this email because you signed up for My Dashboard.
                </p>
                <p style="font-size: 12px; color: #64748b; margin: 0;">
                    &copy; {{ date('Y') }} My Dashboard. All rights reserved.
                </p>
            </td>
        </tr>
    </table>

</body>
</html>