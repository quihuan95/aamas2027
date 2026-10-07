<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ICDSAIA 2026 Registration - Payment Cancelled</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, Helvetica, sans-serif; color: #1f2937; line-height: 1.6;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 24px 0;">
    <tr>
      <td align="center">
        <table role="presentation" width="800" cellspacing="0" cellpadding="0" border="0" style="max-width: 800px; width: 100%; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
          <tr>
            <td style="background-color: #d97706; color: #ffffff; padding: 24px 32px;">
              <h1 style="margin: 0; font-size: 22px; font-weight: bold;">ICDSAIA 2026 &mdash; Payment Cancelled</h1>
            </td>
          </tr>

          <tr>
            <td style="padding: 32px;">
              <p style="margin: 0 0 16px;">Dear {{ $registration->displayName() }},</p>
              <p style="margin: 0 0 16px;">
                Your online payment session for registration <strong>{{ $registration->registration_id }}</strong> was cancelled. No money was charged to your card or bank account for this attempt.
              </p>

              <div style="margin-bottom: 24px; padding: 16px; background-color: #fffbeb; border: 1px solid #fde68a; border-radius: 6px; color: #92400e; font-size: 14px;">
                <strong>Notice:</strong> This registration record is now marked as cancelled. If you still wish to participate in ICDSAIA 2026, please submit a new registration from the beginning using our registration form.
              </div>

              <h2 style="margin: 0 0 12px; font-size: 16px; color: #111827; border-bottom: 2px solid #d97706; padding-bottom: 8px;">Registration Information</h2>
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
                  <td style="padding: 8px 0; font-weight: bold; color: #d97706;">Cancelled</td>
                </tr>
              </table>

              <p style="margin: 0 0 24px; text-align: center;">
                <a href="{{ route('registration.payment.create') }}" style="display: inline-block; background-color: #9b0107; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; padding: 12px 28px; border-radius: 6px;">
                  Register for Conference Again
                </a>
              </p>

              <p style="margin: 0 0 16px; font-size: 14px; color: #6b7280;">
                If you encountered any issues or have questions regarding registration, please feel free to reach out to our Secretariat Team at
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
