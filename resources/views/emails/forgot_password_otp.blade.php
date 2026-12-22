<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kode OTP Reset Password</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f8fafc; font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; color: #0f172a;">
    <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f8fafc; padding: 32px 16px;">
        <tr>
            <td align="center">
                <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="max-width: 480px; background-color: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px; overflow: hidden;">
                    <tr>
                        <td style="padding: 24px 28px 16px 28px; border-bottom: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 13px; font-weight: 600; color: #2563eb; letter-spacing: 0.02em;">WebPKL</p>
                            <h1 style="margin: 6px 0 0 0; font-size: 20px; font-weight: 700; color: #0f172a; line-height: 1.3;">Kode OTP Reset Password</h1>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 24px 28px;">
                            <p style="margin: 0 0 12px 0; font-size: 14px; line-height: 1.6; color: #334155;">
                                Halo {{ $recipientName }},
                            </p>
                            <p style="margin: 0 0 20px 0; font-size: 14px; line-height: 1.6; color: #334155;">
                                Kami menerima permintaan pengaturan ulang kata sandi untuk akun WebPKL Anda. Gunakan kode verifikasi berikut untuk melanjutkan:
                            </p>
                            <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin: 0 0 20px 0;">
                                <tr>
                                    <td align="center" style="background-color: #f1f5f9; border: 1px solid #cbd5e1; border-radius: 8px; padding: 16px;">
                                        <span style="font-size: 28px; font-weight: 700; letter-spacing: 8px; color: #0f172a; font-family: 'Courier New', Courier, monospace;">{{ $otpCode }}</span>
                                    </td>
                                </tr>
                            </table>
                            <p style="margin: 0 0 12px 0; font-size: 13px; line-height: 1.6; color: #475569;">
                                Kode ini berlaku selama <strong>{{ $expiresInMinutes }} menit</strong> dan hanya dapat digunakan satu kali. Jika Anda meminta kode baru, kode ini otomatis tidak berlaku.
                            </p>
                            <p style="margin: 0; font-size: 13px; line-height: 1.6; color: #64748b;">
                                Demi keamanan akun Anda, jangan bagikan kode ini kepada siapa pun. Apabila Anda tidak merasa melakukan permintaan ini, abaikan email ini.
                            </p>
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 16px 28px; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                            <p style="margin: 0; font-size: 12px; color: #64748b; line-height: 1.5;">
                                Email ini dikirim otomatis oleh sistem WebPKL. Mohon tidak membalas email ini.
                            </p>
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
