<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" lang="en">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<meta name="x-apple-disable-message-reformatting" />
<meta name="format-detection" content="telephone=no, date=no, address=no, email=no" />
<title>{{ $subjectLine ?? 'Message from PrimeCore Capitals' }}</title>
<!--[if mso]>
<noscript><xml><o:OfficeDocumentSettings><o:PixelsPerInch>96</o:PixelsPerInch></o:OfficeDocumentSettings></xml></noscript>
<![endif]-->
<style type="text/css">
  /* Reset */
  body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
  table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
  img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
  /* Outlook link fix */
  a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }

  @media only screen and (max-width: 620px) {
    .email-container { width: 100% !important; }
    .fluid { max-width: 100% !important; height: auto !important; }
    .stack-column, .stack-column-center { display: block !important; width: 100% !important; max-width: 100% !important; }
    .pd-mobile { padding: 24px 16px !important; }
    .hide-mobile { display: none !important; }
  }
</style>
</head>

{{-- ═══════════════════════════════════════════════════════════
     Preheader — visible in inbox preview, hidden in email body.
     Keep it descriptive (not spammy) and pad it to ~100 chars
     so Gmail doesn't pull in body text after it.
════════════════════════════════════════════════════════════ --}}
<body style="margin:0; padding:0; background-color:#f0f2f5; word-spacing:normal;">

<div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; color:#f0f2f5; line-height:1px;">
  You have a new message from PrimeCore Capitals.&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
</div>

{{-- ═══════════════════════════════════════════════════════════
     Outer wrapper
════════════════════════════════════════════════════════════ --}}
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
       style="background-color:#f0f2f5;">
<tr>
  <td align="center" style="padding:32px 16px;">

    {{-- ── Email shell (600px) ── --}}
    <table class="email-container" role="presentation" cellspacing="0" cellpadding="0" border="0"
           style="max-width:600px; width:100%; background-color:#ffffff;
                  border-radius:8px; overflow:hidden;
                  box-shadow:0 2px 12px rgba(0,0,0,0.08);">

      {{-- ───────────── HEADER BAND ───────────── --}}
      <tr>
        <td style="background: linear-gradient(135deg, #0a1f44 0%, #1a3a6e 100%);
                   padding:32px 40px; text-align:center;">
          {{-- Logo --}}
          <img src="{{ asset('layer_1.png') }}"
               alt="PrimeCore Capitals"
               width="150"
               style="display:block; margin:0 auto 0 auto; height:auto; border:0; max-width:150px;">
        </td>
      </tr>

      {{-- ───────────── ACCENT STRIPE ───────────── --}}
      <tr>
        <td style="height:4px; background: linear-gradient(90deg, #c8a94e 0%, #e8c96a 50%, #c8a94e 100%);
                   font-size:0; line-height:0;">&nbsp;</td>
      </tr>

      {{-- ───────────── BODY ───────────── --}}
      <tr>
        <td class="pd-mobile" style="padding:40px 44px 32px 44px;">

          {{-- Subject heading --}}
          <h1 style="margin:0 0 24px 0;
                     font-family:Arial, Helvetica, sans-serif;
                     font-size:22px; font-weight:700;
                     color:#0a1f44; line-height:1.3;
                     letter-spacing:-0.3px;">
            {{ $subjectLine }}
          </h1>

          {{-- Divider --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
              <td style="height:1px; background-color:#e8ecf1; font-size:0; line-height:0; margin-bottom:24px;"></td>
            </tr>
          </table>

          <div style="height:20px; font-size:20px; line-height:20px;">&nbsp;</div>

          {{-- Greeting --}}
          <p style="margin:0 0 20px 0;
                    font-family:Arial, Helvetica, sans-serif;
                    font-size:15px; line-height:1.7; color:#2d2d2d;">
            Dear Valued Client,
          </p>

          {{-- Message body --}}
          <div style="font-family:Arial, Helvetica, sans-serif;
                      font-size:15px; line-height:1.8; color:#3a3a3a;
                      margin-bottom:28px;">
            {!! nl2br(e($bodyMessage)) !!}
          </div>

          <div style="height:16px; font-size:16px; line-height:16px;">&nbsp;</div>

          {{-- Signature --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                 style="border-top:1px solid #e8ecf1; padding-top:24px; margin-top:8px;">
            <tr>
              <td style="padding-top:24px;">
                <p style="margin:0;
                          font-family:Arial, Helvetica, sans-serif;
                          font-size:14px; color:#555555; line-height:1.6;">
                  Sincerely,
                </p>
                <p style="margin:4px 0 2px 0;
                          font-family:Arial, Helvetica, sans-serif;
                          font-size:15px; font-weight:700;
                          color:#0a1f44; line-height:1.4;">
                  PrimeCore Capitals Support Team
                </p>
                <p style="margin:0;
                          font-family:Arial, Helvetica, sans-serif;
                          font-size:13px; color:#888888;">
                  <a href="mailto:support@PrimeCoreCpt.org"
                     style="color:#c8a94e; text-decoration:none;">
                    support@PrimeCoreCpt.org
                  </a>
                </p>
              </td>
            </tr>
          </table>

        </td>
      </tr>

      {{-- ───────────── FOOTER ───────────── --}}
      <tr>
        <td style="background-color:#f7f8fa; border-top:1px solid #e8ecf1;
                   padding:24px 44px; text-align:center;">

          {{-- Legal notice --}}
          <p style="margin:0 0 10px 0;
                    font-family:Arial, Helvetica, sans-serif;
                    font-size:12px; color:#888888; line-height:1.6;">
            This email was sent to you because you have an account with PrimeCore Capitals.<br>
            If you did not expect this message, please disregard it or contact our support team.
          </p>

          {{-- Divider --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr><td style="height:1px; background-color:#e0e0e0; font-size:0; line-height:0;"></td></tr>
          </table>
          <div style="height:12px; font-size:12px; line-height:12px;">&nbsp;</div>

          {{-- Copyright --}}
          <p style="margin:0;
                    font-family:Arial, Helvetica, sans-serif;
                    font-size:11px; color:#aaaaaa; line-height:1.5;">
            &copy; {{ date('Y') }} PrimeCore Capitals. All rights reserved.<br>
            PrimeCore Capitals &bull; support@PrimeCoreCpt.org
          </p>

        </td>
      </tr>

    </table>
    {{-- end email shell --}}

    {{-- Bottom spacer text — anti-spam signal (real humans put this) --}}
    <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
           style="max-width:600px; width:100%;">
      <tr>
        <td style="padding:16px 0; text-align:center;
                   font-family:Arial, Helvetica, sans-serif;
                   font-size:11px; color:#aaaaaa;">
          PrimeCore Capitals &bull; support@PrimeCoreCpt.org
        </td>
      </tr>
    </table>

  </td>
</tr>
</table>

</body>
</html>
