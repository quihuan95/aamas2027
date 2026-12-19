<?php

namespace App\Filament;

use Filament\Pages\Page;

abstract class StaffPage extends Page
{
    public static function canAccess(): bool
    {
        return in_array(auth()->user()?->staff_role, config('staff_modules.'.class_basename(static::class), []), true);
    }
}
