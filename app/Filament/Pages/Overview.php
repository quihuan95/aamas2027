<?php

namespace App\Filament\Pages;

use App\Filament\StaffPage;

class Overview extends StaffPage
{
    protected static ?string $title = 'Tổng quan';

    protected string $view = 'filament.overview';

    protected static ?int $navigationSort = 1;
}
