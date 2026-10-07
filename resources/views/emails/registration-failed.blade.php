<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ICDSAIA 2026 Registration - Payment Unsuccessful</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, Helvetica, sans-serif; color: #1f2937; line-height: 1.6;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 24px 0;">
    <tr>
      <td align="center">
        <table role="presentation" width="800" cellspacing="0" cellpadding="0" border="0" style="max-width: 800px; width: 100%; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
          <tr>
            <td style="background-color: #dc2626; color: #ffffff; padding: 24px 32px;">
              <h1 style="margin: 0; font-size: 22px; font-weight: bold;">ICDSAIA 2026 &mdash; Payment Unsuccessful</h1>
            </td>
          </tr>

          <tr>
            <td style="padding: 32px;">
              <p style="margin: 0 0 16px;">Dear {{ $registration->displayName() }},</p>
              <p style="margin: 0 0 16px;">
                We regret to inform you that your online payment attempt for registration <strong>{{ $registration->registration_id }}</strong> was unsuccessful.
              </p>

              @if (filled($reason))
              <div style="margin-bottom: 20px; padding: 14px 16px; background-color: #fef2f2; border: 1px solid #fecaca; border-radius: 6px; color: #991b1b; font-size: 14px;">
                <strong>Failure reason:</strong> {{ $reason }}
              </div>
              @endif

              <div style="margin-bottom: 24px; padding: 16px; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px; color: #374151; font-size: 14px;">
                <strong>Next steps:</strong> If money was not deducted from your account and you wish to attend ICDSAIA 2026, please submit a new registration from the beginning using our registration form. If money was deducted, please contact our support team immediately with your Registration ID.
              </div>

              <h2 style="margin: 0 0 12px; font-size: 16px; color: #111827; border-bottom: 2px solid #dc2626; padding-bottom: 8px;">Registration Information</h2>
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 24px; font-size: 14px;">
                <tr>
                  <td style="padding: 8px 0; width: 160px; color: #6b7280; vertical-align: top;">Registration ID</td>
                  <td style="padding: 8px 0; font-weight: bold;">{{ $registration->registration_id }}</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Full name</td>
                  <td style="padding: 8px 0;">{{ $registration->displayName() }}</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Affiliation</td>
                  <td style="padding: 8px 0;">{{ $registration->affiliation }}</td>
                </tr>
                @if (filled($registration->paper_id))
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Paper ID</td>
                  <td style="padding: 8px 0;">{{ $registration->paper_id }}</td>
                </tr>
                @endif
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Conference type</td>
                  <td style="padding: 8px 0;">{{ $registration->participantTypeLabel() }} ({{ $registration->categoryLabel() }})</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Amount</td>
                  <td style="padding: 8px 0;">{{ number_format($registration->payableVnd()) }} VND ({{ number_format((float) $registration->payableUsd(), 2) }} USD)</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Payment type</td>
                  <td style="padding: 8px 0;">{{ $registration->paymentMethodLabel() }}</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Payment status</td>
                  <td style="padding: 8px 0; font-weight: bold; color: #dc2626;">Failed / Unsuccessful</td>
                </tr>
              </table>

              <p style="margin: 0 0 24px; text-align: center;">
                <a href="{{ route('registration.payment.create') }}" style="display: inline-block; background-color: #9b0107; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; padding: 12px 28px; border-radius: 6px;">
                  Register for Conference Again
                </a>
              </p>

              <p style="margin: 0 0 16px; font-size: 14px; color: #6b7280;">
                If you require assistance or believe this failure was in error, please contact our Secretariat Team at
                <a href="mailto:{{ config('registration.support_email') }}" style="color: #9b0107; text-decoration: underline;">{{ config('registration.support_email') }}</a>.
              </p>

              <p style="margin: 0 0 8px;">Kind regards,</p>
              <p style="margin: 0;"><strong>ICDSAIA 2026 Secretariat Team</strong></p>
            </td>
          </tr>

          <tr>
            <td style="background-color: #f9fafb; padding: 16px 32px; text-align: center; font-size: 12px; color: #6b7280; border-top: 1px solid #e5e7eb;">
              &copy; {{ date('Y') }} ICDSAIA 2026 &mdash; East Asia University of Technology
            </td>
          </tr>
        </table>
      </td>
    </tr>
  </table>
</body>
</html>
