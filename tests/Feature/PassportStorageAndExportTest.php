<?php

namespace Tests\Feature;

use App\Exports\RegistrationsExport;
use App\Models\Registration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Excel as ExcelFormat;
use Maatwebsite\Excel\Facades\Excel;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class PassportStorageAndExportTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
        Storage::fake('public');
        $this->travelTo(now('Asia/Ho_Chi_Minh')->setDate(2026, 9, 28)->setTime(10, 0));
    }

    /**
     * @return array<string, mixed>
     */
    private function payload(string $name, string $idNumber, UploadedFile $document): array
    {
        return [
            'title' => 'Dr.',
            'full_name' => $name,
            'affiliation' => 'EAUT',
            'home_address' => 'Hanoi',
            'bank_name' => 'Test Bank',
            'swift_code' => 'TESTVNVX',
            'bank_account_number' => '123456789',
            'account_holder_name' => $name,
            'country' => 'Vietnam',
            'passport_number' => $idNumber,
            'passport' => $document,
            'phone' => '0900000000',
            'email' => 'user@example.com',
            'paper_id' => '42',
            'dietary_requirement' => 'None',
            'participant_type' => 'delegate',
            'payment_method' => 'bank_transfer',
            'invoice_required' => '0',
            'certificate_required' => '0',
            'consent' => '1',
        ];
    }

    private function pdf(string $name): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, "%PDF-1.4\n1 0 obj<<>>endobj\ntrailer<<>>\n%%EOF");
    }

    public function test_uploaded_id_document_is_stored_per_registration_with_real_extension(): void
    {
        $cases = [
            ['Jpg User', '001', UploadedFile::fake()->image('CCCD Mặt trước.JPG'), 'jpg'],
            ['Png User', '002', UploadedFile::fake()->image('passport.png'), 'png'],
            ['Pdf User', '003', $this->pdf('passport scan.pdf'), 'pdf'],
        ];

        foreach ($cases as [$name, $number, $file, $extension]) {
            $this->post(route('registration.payment.store'), $this->payload($name, $number, $file))
                ->assertRedirect();

            $registration = Registration::query()->where('full_name', $name)->firstOrFail();

            $this->assertSame($number, $registration->passport_number);
            $this->assertSame("registrations/{$registration->id}/passport.{$extension}", $registration->passport_path);
            Storage::disk('public')->assertExists($registration->passport_path);
            $this->assertStringEndsWith("/storage/registrations/{$registration->id}/passport.{$extension}", $registration->passportDocumentUrl());
        }
    }

    public function test_export_links_each_id_document_to_its_own_row_regardless_of_input_order(): void
    {
        foreach (['Alice', 'Bob', 'Carol'] as $index => $name) {
            $this->post(route('registration.payment.store'), $this->payload($name, "ID-{$index}", UploadedFile::fake()->image("{$name}.jpg")))
                ->assertRedirect();
        }

        $withoutDocument = Registration::query()->where('full_name', 'Bob')->firstOrFail();
        $withoutDocument->update(['passport_path' => null]);

        $registrations = Registration::query()->orderByDesc('id')->get();

        $path = tempnam(sys_get_temp_dir(), 'export').'.xlsx';
        file_put_contents($path, Excel::raw(new RegistrationsExport($registrations), ExcelFormat::XLSX));
        $sheet = IOFactory::load($path)->getActiveSheet();
        @unlink($path);

        $this->assertSame('Citizen ID / Passport number', $sheet->getCell('I1')->getValue());
        $this->assertSame('Citizen ID / Passport', $sheet->getCell('Z1')->getValue());

        $expected = Registration::query()->orderBy('id')->get();

        foreach ($expected as $index => $registration) {
            $row = $index + 2;

            $this->assertSame($registration->registration_id, $sheet->getCell("A{$row}")->getValue());
            $this->assertSame($registration->passport_number, $sheet->getCell("I{$row}")->getValue());

            $link = $sheet->getCell("Z{$row}");

            if ($registration->passport_path) {
                $this->assertSame('View ID / passport', $link->getValue());
                $this->assertSame($registration->passportDocumentUrl(), $link->getHyperlink()->getUrl());
            } else {
                $this->assertEmpty($link->getValue());
                $this->assertSame('', $link->getHyperlink()->getUrl());
            }
        }
    }
}
