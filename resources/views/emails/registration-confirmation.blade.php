<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>ICDSAIA 2026 Registration Confirmation</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f4f6f8; font-family: Arial, Helvetica, sans-serif; color: #1f2937; line-height: 1.6;">
  <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="background-color: #f4f6f8; padding: 24px 0;">
    <tr>
      <td align="center">
        <table role="presentation" width="800" cellspacing="0" cellpadding="0" border="0" style="max-width: 800px; width: 100%; background-color: #ffffff; border: 1px solid #e5e7eb; border-radius: 8px; overflow: hidden;">
          <tr>
            <td style="background-color: #9b0107; color: #ffffff; padding: 24px 32px;">
              <h1 style="margin: 0; font-size: 22px; font-weight: bold;">ICDSAIA 2026 Registration Confirmation</h1>
            </td>
          </tr>

          <tr>
            <td style="padding: 32px;">
              <p style="margin: 0 0 16px;">Dear {{ $registration->displayName() }},</p>
              <p style="margin: 0 0 24px;">Your registration has been received. Please save this email for future reference.</p>

              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 24px; background-color: #f9fafb; border: 1px solid #e5e7eb; border-radius: 6px;">
                <tr>
                  <td style="padding: 16px 20px;">
                    <p style="margin: 0 0 8px; font-size: 14px;"><strong>Event:</strong> International Conference on Data Science, AI and Applications (ICDSAIA 2026)</p>
                    <p style="margin: 0 0 8px; font-size: 14px;"><strong>Date:</strong> December 09th – 10th, 2026</p>
                    <p style="margin: 0; font-size: 14px;"><strong>Venue:</strong> East Asia University of Technology, Hanoi, Vietnam</p>
                  </td>
                </tr>
              </table>

              <h2 style="margin: 0 0 12px; font-size: 16px; color: #111827; border-bottom: 2px solid #9b0107; padding-bottom: 8px;">Registration Details</h2>
              <table role="presentation" width="100%" cellspacing="0" cellpadding="0" border="0" style="margin-bottom: 24px; font-size: 14px;">
                <tr>
                  <td style="padding: 8px 0; width: 160px; color: #6b7280; vertical-align: top;">Registration ID.</td>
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
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Country</td>
                  <td style="padding: 8px 0;">{{ $registration->country }}</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Email</td>
                  <td style="padding: 8px 0;">{{ $registration->email }}</td>
                </tr>
                @if (filled($registration->paper_id))
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Paper ID</td>
                  <td style="padding: 8px 0;">{{ $registration->paper_id }}</td>
                </tr>
                @endif
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Conference fee</td>
                  <td style="padding: 8px 0;">{{ number_format((float) $registration->amount_usd, 2) }} USD / {{ number_format($registration->amount_vnd) }} VND</td>
                </tr>
                @if ((float) $registration->processing_fee_usd > 0 || (int) $registration->processing_fee_vnd > 0)
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">OnePay platform fee (6%)</td>
                  <td style="padding: 8px 0;">{{ number_format((float) $registration->processing_fee_usd, 2) }} USD / {{ number_format($registration->processing_fee_vnd) }} VND</td>
                </tr>
                @endif
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Conference type</td>
                  <td style="padding: 8px 0;">{{ $registration->participantTypeLabel() }} ({{ $registration->categoryLabel() }})</td>
                </tr>
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Total amount</td>
                  <td style="padding: 8px 0; font-weight: bold; color: #9b0107;">
                    {{ number_format((float) $registration->payableUsd(), 2) }} USD / {{ number_format($registration->payableVnd()) }} VND
                  </td>
                </tr>
                @unless ($registration->isFree())
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Payment type</td>
                  <td style="padding: 8px 0;">{{ $registration->paymentMethodLabel() }}</td>
                </tr>
                @endunless
                <tr>
                  <td style="padding: 8px 0; color: #6b7280; vertical-align: top;">Payment status</td>
                  <td style="padding: 8px 0; font-weight: bold; color: {{ $registration->isPaid() ? '#059669' : '#d97706' }};">{{ $registration->status->emailLabel() }}</td>
                </tr>
              </table>

              @if ($registration->isFree())
                <p style="margin: 0 0 16px; font-size: 14px;">
                  No payment is required for your registration. If you need any further assistance, please contact us at:
                  <a href="mailto:{{ config('registration.support_email') }}" style="color: #9b0107; text-decoration: underline;">{{ config('registration.support_email') }}</a>
                </p>
              @elseif ($registration->isBankTransfer())
                <p style="margin: 0 0 8px; font-size: 14px;">
                  Please use this payment reference when making the bank transfer:
                  <strong>{{ $registration->bankTransferReference() }}</strong>
                </p>
                <p style="margin: 0 0 16px; font-size: 14px;">
                  @if ($registration->bank_transfer_proof_path)
                    Your proof of bank transfer has been received. Payment status will be updated after the accounting team confirms the transfer.
                  @else
                    After making the transfer, please upload your proof of payment (receipt or screenshot) using the button below.
                    Payment status will be updated after the accounting team confirms the transfer.
                  @endif
                </p>
                @unless ($registration->isPaid())
                  <p style="margin: 0 0 16px;">
                    <a href="{{ $registration->bankTransferProofUploadUrl() }}" style="display: inline-block; background-color: #16a34a; color: #ffffff; text-decoration: none; font-weight: bold; font-size: 14px; padding: 10px 20px; border-radius: 6px;">
                      {{ $registration->bank_transfer_proof_path ? 'Replace proof of payment' : 'Upload proof of payment' }}
                    </a>
                  </p>
                  <p style="margin: 0 0 16px; font-size: 12px; color: #6b7280;">
                    This link does not expire. You can also upload later on
                    <a href="{{ route('registration.payment.proof.find') }}" style="color: #9b0107; text-decoration: underline;">{{ route('registration.payment.proof.find') }}</a>
                    using your Registration ID and email, or email your proof to
                    <a href="mailto:{{ config('registration.support_email') }}" style="color: #9b0107; text-decoration: underline;">{{ config('registration.support_email') }}</a>.
                  </p>
                @endunless
              @else
                <p style="margin: 0 0 16px; font-size: 14px;">
                  If you need any further assistance, please feel free to contact us at:
                  <a href="mailto:{{ config('registration.support_email') }}" style="color: #9b0107; text-decoration: underline;">{{ config('registration.support_email') }}</a>
                </p>
              @endif

              <p style="margin: 0 0 8px;">We look forward to seeing you in Hanoi City!</p>
              <p style="margin: 0;">Kind regards,<br><strong>ICDSAIA 2026 Registration Team</strong></p>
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
