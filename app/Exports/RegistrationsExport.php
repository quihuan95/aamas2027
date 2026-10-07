<?php

namespace App\Exports;

use App\Models\Registration;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Cell\Hyperlink;
use PhpOffice\PhpSpreadsheet\Style\Font;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RegistrationsExport implements FromCollection, ShouldAutoSize, WithEvents, WithHeadings, WithMapping, WithStyles
{
    private const PASSPORT_COLUMN = 'Z';

    private const STUDENT_PROOF_COLUMN = 'AA';

    private const BANK_TRANSFER_PROOF_COLUMN = 'AB';

    /**
     * @param  Collection<int, Registration>  $registrations
     */
    private readonly Collection $registrations;

    public function __construct(Collection $registrations)
    {
        $this->registrations = $registrations->sortBy('id')->values();
    }

    public function collection(): Collection
    {
        return $this->registrations;
    }

    public function headings(): array
    {
        return [
            'Registration ID',
            'Title',
            'Full name',
            'Email',
            'Paper ID',
            'Phone',
            'Affiliation',
            'Country',
            'Citizen ID / Passport number',
            'Home address',
            'Dietary requirement',
            'Dietary other',
            'Registration period',
            'Participant type',
            'Payment method',
            'Fee (USD)',
            'Platform fee (USD)',
            'Total (USD)',
            'Fee (VND)',
            'Status',
            'Invoice required',
            'Invoice name',
            'Invoice tax code',
            'Invoice address',
            'Certificate required',
            'Citizen ID / Passport',
            'Student proof',
            'Bank transfer proof',
            'PayPal order ID',
            'Transaction / capture ID',
            'Submitted at',
            'Paid at',
        ];
    }

    /**
     * @param  Registration  $registration
     */
    public function map($registration): array
    {
        return [
            $registration->registration_id,
            $registration->title,
            $registration->full_name,
            $registration->email,
            $registration->paper_id,
            $registration->phone,
            $registration->affiliation,
            $registration->country,
            $registration->passport_number,
            $registration->home_address,
            $registration->dietary_requirement,
            $registration->dietary_other,
            $registration->categoryLabel(),
            $registration->participantTypeLabel(),
            $registration->paymentMethodLabel(),
            $registration->amount_usd,
            $registration->processing_fee_usd,
            $registration->payableUsd(),
            $registration->payableVnd(),
            $registration->status?->getLabel() ?? (string) $registration->status?->value,
            $registration->invoice_required ? 'Yes' : 'No',
            $registration->invoice_name,
            $registration->invoice_tax_code,
            $registration->invoice_address,
            $registration->certificate_required ? 'Yes' : 'No',
            $registration->passportDocumentUrl() ? 'View ID / passport' : '',
            $registration->studentProofDocumentUrl() ? 'View student proof' : '',
            $registration->bankTransferProofDocumentUrl() ? 'View bank transfer proof' : '',
            $registration->paypal_order_id,
            $registration->vnp_transaction_no,
            $registration->created_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'),
            $registration->paid_at?->timezone('Asia/Ho_Chi_Minh')->format('d/m/Y H:i'),
        ];
    }

    public function styles(Worksheet $sheet): array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function (AfterSheet $event): void {
                $sheet = $event->sheet->getDelegate();

                $this->registrations->values()->each(function (Registration $registration, int $index) use ($sheet): void {
                    $row = $index + 2;

                    $this->applyDocumentHyperlink(
                        $sheet,
                        self::PASSPORT_COLUMN.$row,
                        $registration->passportDocumentUrl(),
                        'View ID / passport',
                    );

                    $this->applyDocumentHyperlink(
                        $sheet,
                        self::STUDENT_PROOF_COLUMN.$row,
                        $registration->studentProofDocumentUrl(),
                        'View student proof',
                    );

                    $this->applyDocumentHyperlink(
                        $sheet,
                        self::BANK_TRANSFER_PROOF_COLUMN.$row,
                        $registration->bankTransferProofDocumentUrl(),
                        'View bank transfer proof',
                    );
                });
            },
        ];
    }

    private function applyDocumentHyperlink(Worksheet $sheet, string $coordinate, ?string $url, string $label): void
    {
        if (! filled($url)) {
            return;
        }

        $cell = $sheet->getCell($coordinate);
        $cell->setValue($label);
        $cell->setHyperlink(new Hyperlink($url, $label));
        $sheet->getStyle($coordinate)->getFont()
            ->setColor(new \PhpOffice\PhpSpreadsheet\Style\Color('FF0563C1'))
            ->setUnderline(Font::UNDERLINE_SINGLE);
    }
}
