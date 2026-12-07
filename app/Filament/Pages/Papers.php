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
            if ($header !== ['paper_id','title','track','paper_type','author_emails']) {
                throw ValidationException::withMessages(['file'=>'Invalid CSV header.']);
            }
            DB::transaction(function () use ($stream) {
                $line = 1;
                while (($row = fgetcsv($stream, escape:'')) !== false) {
                    $line++;
                    if ($row === [null]) continue;
                    if (count($row) !== 5) throw ValidationException::withMessages(['file'=>"Invalid row $line"]);
                    [$id,$title,$track,$type,$emails] = array_map('trim',$row);
                    $authors = array_unique(array_map(fn($s)=>strtolower(trim($s)),explode(';',$emails)));
                    validator(compact('id','title','track','type','authors'), [
                        'id'=>'required|string|max:255','title'=>'required|string|max:1000','track'=>'required|max:255',
                        'type'=>'required|max:255','authors.*'=>'required|email|max:254',
                    ])->validate();
                    DB::table('accepted_papers')->updateOrInsert(['paper_id'=>$id],[
                        'title'=>$title,'track'=>strtolower($track),'paper_type'=>$type,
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
