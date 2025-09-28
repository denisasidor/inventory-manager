<?php

namespace App\Filament\Resources;
use App\Models\Item;
use App\Models\Location;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Model;




use App\Filament\Resources\StockMovementResource\Pages;
use App\Filament\Resources\StockMovementResource\RelationManagers;
use App\Models\StockMovement;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class StockMovementResource extends Resource
{

    public static function canViewAny(): bool
    {
        return true;
    }

    public static function canCreate(): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canEdit(Model $record): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }

    public static function canDelete(Model $record): bool
    {
        return auth()->user()?->hasRole('admin') ?? false;
    }
    public static function getNavigationLabel(): string
    {
        return __('messages.stock_movements_title');
    }
    protected static ?string $model = StockMovement::class;
    protected static ?int $navigationSort = 3;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-trending-down';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Select::make('stock_id')
                    ->relationship('stock', 'id')
                    ->label(__('messages.item'))
                    ->getOptionLabelFromRecordUsing(
                        fn ($record) => $record->item->name . ' @ ' . $record->location->name
                    )
                    ->required(),


                Select::make('type')
                    ->label(__('messages.type'))
                ->options([
                    'in' => __('messages.in'),
                    'out' => __('messages.out'),
                ])
                ->required(),

            TextInput::make('quantity')
                ->label(__('messages.quantity'))
                ->numeric()
                ->required(),
            Textarea::make('notes')
             ->label(__('messages.notes'))
             ->placeholder(__('messages.notes_message'))
             ->columnSpanFull()
             ->rows(3)
             ->maxLength(1000),
        ]);
    }

    public static function table(Table $table): Table
    {

        return $table

            ->columns([
                TextColumn::make('stock.item.name')->label(__('messages.item'))->searchable()->sortable(),
                TextColumn::make('stock.location.name')->label(__('messages.location'))->searchable()->sortable(),
                TextColumn::make('type')->label(__('messages.movement'))->searchable()->sortable(),
                TextColumn::make('quantity')->label(__('messages.quantity'))->searchable()->sortable(),
                TextColumn::make('created_at')->label(__('messages.created_at'))->dateTime()->searchable()->sortable(),
                TextColumn::make('notes')
                    ->label(__('messages.notes'))
                    ->limit(50)
                    ->tooltip(fn ($record) => $record->notes)->searchable()->sortable(),
            ])

            ->defaultSort('created_at', 'desc')
            ->filters([
                SelectFilter::make('location')
                    ->label(__('messages.location'))
                    ->options(Location::all()->pluck('name', 'id'))
                    ->query(function ($query, $data) {
                        if ($data['value']) {
                            $query->whereHas('stock.location', function ($q) use ($data) {
                                $q->where('id', $data['value']);
                            });
                        }
                    }),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStockMovements::route('/'),
            'create' => Pages\CreateStockMovement::route('/create'),
            'edit' => Pages\EditStockMovement::route('/{record}/edit'),
        ];
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()
            ->whereHas('stock.item', function ($query) {
                $query->where('company_id', auth()->user()->company_id);
            });
    }

    public static function getNavigationGroup(): ?string
    {
        return __('messages.inventory');
    }

}
