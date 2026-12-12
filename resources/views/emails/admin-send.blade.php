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
  body, table, td, a { -webkit-text-size-adjust: 100%; -ms-text-size-adjust: 100%; }
  table, td { mso-table-lspace: 0pt; mso-table-rspace: 0pt; }
  img { -ms-interpolation-mode: bicubic; border: 0; outline: none; text-decoration: none; }
  a[x-apple-data-detectors] { color: inherit !important; text-decoration: none !important; }

  /* ── Rich-text body styles (Quill output) ───────────── */
  strong, b { font-weight: 700 !important; }
  em, i     { font-style: italic !important; }
  u         { text-decoration: underline !important; }
  s         { text-decoration: line-through !important; }
  h1 { font-size: 1.4em !important; margin: .6em 0 !important; }
  h2 { font-size: 1.25em !important; margin: .5em 0 !important; }
  h3 { font-size: 1.1em !important; margin: .4em 0 !important; }
  ul, ol    { padding-left: 1.4em !important; margin: .4em 0 !important; }
  li        { margin-bottom: .25em !important; }
  a         { color: #ff782d !important; }
  blockquote {
      border-left: 4px solid #3653a7;
      margin: .6em 0;
      padding-left: 12px;
      color: #555;
  }

  @media only screen and (max-width: 620px) {
    .email-wrap  { width: 100% !important; }
    .pd-body     { padding: 28px 20px !important; }
    .pd-footer   { padding: 20px !important; }
    .logo-img    { width: 120px !important; }
    .divider-bar { display: none !important; }
  }
</style>
</head>

<body style="margin:0; padding:0; background-color:#f3f7ff; word-spacing:normal;">

{{-- ── Preheader (inbox snippet) – padded with zero-width joiners so Gmail ──
     doesn't pull body text into the preview after it.                     --}}
<div style="display:none; max-height:0; overflow:hidden; mso-hide:all; font-size:1px; color:#f3f7ff; line-height:1px;">
  You have a new message from PrimeCore Capitals.&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;&nbsp;&zwnj;
</div>

{{-- ══════════════════════════════════════════════════════════════
     OUTER WRAPPER
══════════════════════════════════════════════════════════════ --}}
<table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
       style="background-color:#f3f7ff;">
<tr>
  <td align="center" style="padding: 36px 12px 36px 12px;">

    {{-- ─── Email card ─────────────────────────────────────────── --}}
    <table class="email-wrap" role="presentation" cellspacing="0" cellpadding="0" border="0"
           style="max-width:600px; width:100%; background-color:#ffffff;
                  border-radius:12px; overflow:hidden;
                  box-shadow:0 4px 24px rgba(54,83,167,0.10);">

      {{-- ═════════ HEADER ════════════════════════════════════════ --}}
      <tr>
        <td style="background-color:#3653a7; padding:0;">

          {{-- top orange stripe --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
              <td style="height:5px; background-color:#ff782d; font-size:0; line-height:0;">&nbsp;</td>
            </tr>
          </table>

          {{-- logo + brand name row --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
              <td align="center" style="padding: 28px 32px 24px 32px;">
                <img class="logo-img"
                     src="{{ asset('layer_1.png') }}"
                     alt="PrimeCore Capitals"
                     width="140"
                     style="display:block; margin:0 auto; height:auto; border:0; max-width:140px;">
                <!-- <p style="margin: 10px 0 0 0;
                           font-family: Arial, Helvetica, sans-serif;
                           font-size: 11px;
                           letter-spacing: 2.5px;
                           text-transform: uppercase;
                           color: rgba(255,255,255,0.65);">
                  Official Communication
                </p> -->
              </td>
            </tr>
          </table>

        </td>
      </tr>

      {{-- ═════════ SUBJECT BANNER ════════════════════════════════ --}}
      <tr>
        <td style="background-color:#252831; padding: 18px 36px;">
          <p style="margin:0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 17px;
                    font-weight: 700;
                    color: #ffffff;
                    line-height: 1.4;
                    letter-spacing: -0.2px;">
            {{ $subjectLine }}
          </p>
        </td>
      </tr>

      {{-- ═════════ BODY ══════════════════════════════════════════ --}}
      <tr>
        <td class="pd-body" style="padding: 36px 36px 28px 36px;">

          {{-- greeting --}}
          <!-- <p style="margin: 0 0 18px 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 15px; color: #252831; line-height: 1.6;">
            Dear Valued Client,
          </p> -->

          {{-- orange rule --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
              <td style="height:3px; width:48px; background-color:#ff782d;
                         font-size:0; line-height:0; border-radius:2px;">&nbsp;</td>
              <td style="font-size:0; line-height:0;">&nbsp;</td>
            </tr>
          </table>

          <div style="height:20px; font-size:20px; line-height:20px;">&nbsp;</div>

          {{-- message content
               $bodyMessage may be plain text (legacy) or HTML (rich editor).
               We detect HTML by checking for a tag; plain text gets nl2br. --}}
          <div style="font-family: Arial, Helvetica, sans-serif;
                      font-size: 15px; line-height: 1.8; color: #3a3a3a;
                      margin-bottom: 32px;">
            @if(strip_tags($bodyMessage) !== $bodyMessage)
              {{-- HTML from rich editor – render directly --}}
              {!! $bodyMessage !!}
            @else
              {{-- plain text – preserve line-breaks --}}
              {!! nl2br(e($bodyMessage)) !!}
            @endif
          </div>

          {{-- CTA box --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                 style="background-color:#f3f7ff; border-radius:8px;
                        border-left:4px solid #3653a7; margin-bottom:32px;">
            <tr>
              <td style="padding:16px 20px;">
                <p style="margin:0;
                           font-family: Arial, Helvetica, sans-serif;
                           font-size:13px; color:#3653a7; font-weight:700;
                           text-transform:uppercase; letter-spacing:0.8px;
                           margin-bottom:4px;">
                  Need help?
                </p>
                <p style="margin:0;
                           font-family: Arial, Helvetica, sans-serif;
                           font-size:13px; color:#555555; line-height:1.6;">
                  Reply to this email or contact us at
                  <a href="mailto:support@PrimeCoreCpt.org"
                     style="color:#ff782d; text-decoration:none; font-weight:600;">
                    support@PrimeCoreCpt.org
                  </a>
                </p>
              </td>
            </tr>
          </table>

          {{-- signature --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%"
                 style="border-top:1px solid #e9e9ea;">
            <tr>
              <td style="padding-top:24px;">
                <p style="margin:0 0 2px 0;
                           font-family: Arial, Helvetica, sans-serif;
                           font-size:14px; color:#666666; line-height:1.5;">
                  Kind regards,
                </p>
                <p style="margin:0;
                           font-family: Arial, Helvetica, sans-serif;
                           font-size:15px; font-weight:700; color:#3653a7;">
                  PrimeCore Capitals Support Team
                </p>
              </td>
            </tr>
          </table>

        </td>
      </tr>

      {{-- ═════════ FOOTER ════════════════════════════════════════ --}}
      <tr>
        <td class="pd-footer"
            style="background-color:#252831; padding:24px 36px; text-align:center;">

          <p style="margin: 0 0 10px 0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 12px; color: rgba(255,255,255,0.55);
                    line-height: 1.6;">
            This email was sent to you because you hold an account with PrimeCore Capitals.<br>
            If you did not expect this message, please contact our support team.
          </p>

          {{-- footer divider --}}
          <table role="presentation" cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
              <td style="height:1px; background-color:rgba(255,255,255,0.1);
                         font-size:0; line-height:0;"></td>
            </tr>
          </table>
          <div style="height:14px; font-size:14px; line-height:14px;">&nbsp;</div>

          {{-- brand name + copyright --}}
          <p style="margin:0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 12px; font-weight:700; color:#ff782d;
                    letter-spacing:1px; text-transform:uppercase;
                    margin-bottom:4px;">
            PrimeCore Capitals
          </p>
          <p style="margin:0;
                    font-family: Arial, Helvetica, sans-serif;
                    font-size: 11px; color: rgba(255,255,255,0.35);">
            &copy; {{ date('Y') }} PrimeCore Capitals. All rights reserved.
          </p>

        </td>
      </tr>

      {{-- bottom orange stripe --}}
      <tr>
        <td style="height:5px; background-color:#ff782d; font-size:0; line-height:0;">&nbsp;</td>
      </tr>

    </table>
    {{-- end card --}}

    {{-- below-card address line (CAN-SPAM) --}}
    <table role="presentation" cellspacing="0" cellpadding="0" border="0"
           style="max-width:600px; width:100%;">
      <tr>
        <td style="padding:14px 0; text-align:center;
                   font-family:Arial, Helvetica, sans-serif;
                   font-size:11px; color:#8e9bbd;">
          PrimeCore Capitals &bull; support@PrimeCoreCpt.org
        </td>
      </tr>
    </table>

  </td>
</tr>
</table>

</body>
</html>
