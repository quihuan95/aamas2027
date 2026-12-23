<?php

namespace App\Support;

use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class PaperCoverage
{
    public static function declaredAuthor(string $email): bool
    {
        $payload = DB::table('delegate_draft_steps')->where(['email' => $email, 'step' => 3])->value('payload');

        return $payload && !empty(json_decode(Crypt::decryptString($payload), true, flags: JSON_THROW_ON_ERROR)['author']);
    }

    public static function isMainTrack(object $paper): bool
    {
        return in_array(Str::slug($paper->track), ['main', 'main-track'], true);
    }

    public static function isRequired(object $paper): bool
    {
        $track = Str::slug($paper->track);
        $type = Str::slug($paper->paper_type);
        $requiredTracks = ['demo', 'blue-sky', 'jaamas'];

        return !in_array($track, ['workshop', 'workshop-track'], true) && (
            in_array($track, $requiredTracks, true)
            || in_array($type, $requiredTracks, true)
            || (self::isMainTrack($paper) && in_array($type, ['full', 'full-paper', 'extended', 'extended-abstract'], true))
        );
    }

    public static function isConfirmed(object $paper): bool
    {
        return (bool) $paper->registered_by_email && (!$paper->coverage_charge_id || $paper->coverage_paid_at);
    }
}
