<?php

declare(strict_types=1);

namespace App\Filament\Resources;

use App\Filament\Resources\BranchRoutingRuleResource\Pages;
use App\Models\BranchRoutingRule;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class BranchRoutingRuleResource extends Resource
{
    protected static ?string $model = BranchRoutingRule::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $navigationGroup = 'Service';

    protected static ?string $navigationLabel = 'Routing rules';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Select::make('branch_id')->relationship('branch', 'name')->required(),
            Forms\Components\TextInput::make('state')->maxLength(255)
                ->helperText('Match by state name, for example Haryana.'),
            Forms\Components\TextInput::make('pin_prefix')->maxLength(6)
                ->helperText('Match by the first digits of the PIN code. PIN prefix rules are checked before state rules.'),
            Forms\Components\TextInput::make('priority')->numeric()->default(10)->required()
                ->helperText('Higher number wins when more than one rule matches.'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('branch.name')->sortable(),
                Tables\Columns\TextColumn::make('state')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('pin_prefix')->label('PIN prefix')->searchable(),
                Tables\Columns\TextColumn::make('priority')->sortable(),
            ])
            ->defaultSort('state')
            ->filters([Tables\Filters\SelectFilter::make('branch')->relationship('branch', 'name')])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\DeleteBulkAction::make()]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBranchRoutingRules::route('/'),
            'create' => Pages\CreateBranchRoutingRule::route('/create'),
            'edit' => Pages\EditBranchRoutingRule::route('/{record}/edit'),
        ];
    }
}
