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
