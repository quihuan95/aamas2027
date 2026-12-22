<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Livewire\WithFileUploads;

class Papers extends StaffPage
{
    use WithFileUploads;

    protected static ?string $title = 'Bài báo';
    protected static ?int $navigationSort = 4;
    protected string $view = 'filament.papers';
    public $file;

    protected function getViewData(): array
    {
        $reviews = [];
        foreach (DB::table('delegate_draft_steps')->where('step',4)->cursor() as $row) {
            $draft = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($row->payload),true);
            foreach (preg_split('/\R/', $draft['paper_ids'] ?? '', flags:PREG_SPLIT_NO_EMPTY) as $paperId) {
                $reviews[] = ['email'=>$row->email,'paper_id'=>$paperId];
            }
        }
        $uncovered = DB::table('accepted_papers as papers')
            ->leftJoin('delegate_charges as charge', 'charge.id', '=', 'papers.coverage_charge_id')
            ->select('papers.*', 'charge.paid_at as coverage_paid_at', 'charge.transfer_hold_until')
            ->orderBy('papers.paper_id')->cursor()
            ->filter(fn ($paper) => \App\Support\PaperCoverage::isRequired($paper)
                && !\App\Support\PaperCoverage::isConfirmed($paper));

        return ['reviews'=>$reviews, 'uncovered'=>$uncovered->take(50)];
    }

    public function review(string $email, string $paperId, bool $approved): void
    {
        abort_unless(static::canAccess(),403);
        DB::transaction(function () use ($email,$paperId,$approved) {
            $query = DB::table('delegate_draft_steps')->where(['email'=>$email,'step'=>4]);
            $row = $query->lockForUpdate()->firstOrFail();
            $draft = json_decode(\Illuminate\Support\Facades\Crypt::decryptString($row->payload),true);
            $ids = preg_split('/\R/', $draft['paper_ids'] ?? '', flags:PREG_SPLIT_NO_EMPTY);
            if (!in_array($paperId,$ids,true)) return;
            if ($approved) {
                if (!DB::table('accepted_papers')->where('paper_id',$paperId)->exists()) {
                    $this->addError('review','Cần nhập bài vào danh sách bài được nhận trước khi duyệt.');
                    return;
                }
                DB::table('accepted_paper_authors')->insertOrIgnore(['paper_id'=>$paperId,'email'=>$email]);
            }
            $draft['paper_reviews'][$paperId] = $approved ? 'approved' : 'declined';
            $draft['paper_ids'] = implode("\n", array_diff($ids,[$paperId]));
            $query->update(['payload'=>\Illuminate\Support\Facades\Crypt::encryptString(json_encode($draft,JSON_THROW_ON_ERROR)), 'updated_at'=>now()]);
        });
    }

    public function import(): void
    {
        abort_unless(static::canAccess(), 403);
        $this->validate(['file'=>'required|file|max:5120|extensions:csv']);
        $stream = fopen($this->file->getRealPath(), 'rb');
        try {
            $header = fgetcsv($stream, escape:'');
            if ($header) $header[0] = ltrim($header[0], "\xEF\xBB\xBF");
            $columns = ['paper_id','title','track','paper_type','author_emails'];
            $withCoverage = $header === [...$columns, 'registered_by_email'];
            if (!$withCoverage && $header !== $columns) {
                throw ValidationException::withMessages(['file'=>'Invalid CSV header.']);
            }
            DB::transaction(function () use ($stream, $withCoverage) {
                $line = 1;
                while (($row = fgetcsv($stream, escape:'')) !== false) {
                    $line++;
                    if ($row === [null]) continue;
                    if (count($row) !== ($withCoverage ? 6 : 5)) throw ValidationException::withMessages(['file'=>"Invalid row $line"]);
                    [$id,$title,$track,$type,$emails] = array_map('trim',$row);
                    $authors = array_unique(array_map(fn($s)=>strtolower(trim($s)),explode(';',$emails)));
                    validator(compact('id','title','track','type','authors'), [
                        'id'=>'required|string|max:255','title'=>'required|string|max:1000','track'=>'required|max:255',
                        'type'=>'required|max:255','authors.*'=>'required|email|max:254',
                    ])->validate();
                    $coverage = [];
                    if ($withCoverage) {
                        $owner = strtolower(trim($row[5]));
                        if ($owner !== '' && !in_array($owner, $authors, true)) {
                            throw ValidationException::withMessages(['file'=>"Registered delegate must be an author on row $line."]);
                        }
                        $coverage['registered_by_email'] = $owner ?: null;
                        $coverage['coverage_charge_id'] = null;
                    }
                    DB::table('accepted_papers')->updateOrInsert(['paper_id'=>$id],[
                        ...$coverage, 'title'=>$title,'track'=>strtolower($track),'paper_type'=>$type,
                    ]);
                    DB::table('accepted_paper_authors')->where('paper_id',$id)->delete();
                    foreach ($authors as $email) DB::table('accepted_paper_authors')->insert(['paper_id'=>$id,'email'=>$email]);
                }
            });
        } finally {
            fclose($stream);
        }
        $this->reset('file');
    }
}
