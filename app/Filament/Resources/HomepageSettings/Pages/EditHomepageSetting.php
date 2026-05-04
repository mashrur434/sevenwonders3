<?php

namespace App\Filament\Resources\HomepageSettings\Pages;

use App\Filament\Resources\HomepageSettings\HomepageSettingResource;
use App\Models\HomepageSetting;
use Filament\Resources\Pages\EditRecord;

class EditHomepageSetting extends EditRecord
{
    protected static string $resource = HomepageSettingResource::class;

    /**
     * Always edit the singleton settings record (id = 1).
     */
    public function mount(int|string $record = 1): void
    {
        HomepageSetting::instance(); // ensure it exists
        parent::mount(1);
    }

    protected function getHeaderActions(): array
    {
        return []; // no delete on a settings record
    }
}
