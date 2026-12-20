<?php

declare(strict_types=1);

namespace App\Filament\Resources\BranchRoutingRuleResource\Pages;

use App\Filament\Resources\BranchRoutingRuleResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListBranchRoutingRules extends ListRecords
{
    protected static string $resource = BranchRoutingRuleResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
