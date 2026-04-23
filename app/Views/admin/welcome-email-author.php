<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Welcome to Our Author Community</title>
</head>
<body style="font-family: Arial, Helvetica, sans-serif; background:#f5f6fa; padding:20px;">

    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="20" cellspacing="0" style="background:#ffffff; border-radius:8px;">

                    <tr>
                        <td>
                            <h2 style="color:#2c3e50;">Welcome aboard, <?= esc($name) ?>! 🎉</h2>

                            <p style="color:#333;">
                                We’re delighted to welcome you to <strong>Your Website Name</strong> as an
                                <strong>Author</strong>. Your profile has been successfully created, and you
                                are now officially part of our content community.
                            </p>

                            <p style="color:#333;">
                                As an author, you’ll be able to:
                            </p>

                            <ul style="color:#333;">
                                <li>Create and publish insightful articles</li>
                                <li>Share your expertise with a growing audience</li>
                                <li>Build your personal author profile</li>
                                <li>Connect with readers and fellow contributors</li>
                            </ul>

                            <hr style="border:none; border-top:1px solid #eaeaea; margin:20px 0;">

                            <p style="color:#333;">
                                <strong>Your Registered Details:</strong>
                            </p>

                            <p style="color:#333;">
                                <strong>Name:</strong> <?= esc($name) ?><br>
                                <strong>Email:</strong> <?= esc($email) ?><br>
                                <strong>Role:</strong> Author
                            </p>

                            <p style="color:#333;">
                                If you notice any incorrect information or need assistance, feel free to reach
                                out to our support team.
                            </p>

                            <p style="color:#333;">
                                We’re excited to see your ideas come to life and look forward to your
                                contributions!
                            </p>

                            <br>

                            <p style="color:#333;">
                                Warm regards,<br>
                                <strong>The Your Website Team</strong>
                            </p>

                            <p style="font-size:12px; color:#888;">
                                This is an automated message. Please do not reply to this email.
                            </p>

                        </td>
                    </tr>

                </table>
            </td>
        </tr>
    </table>

</body>
</html>
