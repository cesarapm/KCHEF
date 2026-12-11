<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ChefServiceResource\Pages;
use App\Models\OrderService;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ChefServiceResource extends Resource
{
    protected static ?string $model = OrderService::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'My Services';

    protected static ?int $navigationSort = 15;

    public static function canAccess(): bool
    {
        return auth()->user()?->role === 'chef';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Service Information')
                ->schema([
                    Forms\Components\TextInput::make('service_number')
                        ->numeric()
                        ->minValue(1)
                        ->required()
                        ->disabled()
                        ->dehydrated(),

                    Forms\Components\TextInput::make('title')
                        ->maxLength(255)
                        ->required(),

                    Forms\Components\Textarea::make('description')
                        ->maxLength(1000)
                        ->columnSpanFull(),

                    Forms\Components\Select::make('status')
                        ->options(OrderService::statusOptions())
                        ->required(),

                    Forms\Components\DateTimePicker::make('scheduled_at')
                        ->label('Scheduled At')
                        ->nullable()
                        ->helperText('Optional: schedule it later from the calendar.'),
                ])
                ->columns(2),

            Forms\Components\Section::make('Chef Free Menu - Custom')
                ->description('Write a free menu proposal for this service.')
                ->collapsible()
                ->schema([
                    Forms\Components\TextInput::make('configuration.free_menu_title')
                        ->label('Menu title')
                        ->maxLength(255)
                        ->columnSpanFull(),

                    Forms\Components\MarkdownEditor::make('configuration.free_menu_markdown')
                        ->label('Chef menu (Markdown)')
                        ->helperText('Write the menu freely for this service.')
                        ->columnSpanFull(),

                    Forms\Components\Actions::make([
                        Forms\Components\Actions\Action::make('selectFromLibrary')
                            ->label('📚 Fill from Master Menu')
                            ->icon('heroicon-m-sparkles')
                            ->color('info')
                            ->size('lg')
                            ->modalWidth('3xl')
                            ->form([
                                Forms\Components\Select::make('dishId')
                                    ->label('Select Dish from Library')
                                    ->options(function () {
                                        return \App\Models\MasterMenuDish::where('is_active', true)
                                            ->get()
                                            ->mapWithKeys(fn ($dish) => [
                                                $dish->id => $dish->title . ' - ' . \Illuminate\Support\Str::limit($dish->description_markdown ?? '', 50),
                                            ])
                                            ->toArray();
                                    })
                                    ->searchable()
                                    ->preload()
                                    ->required(),
                            ])
                            ->action(function (array $data, Forms\Set $set) {
                                if (!isset($data['dishId'])) return;

                                $dish = \App\Models\MasterMenuDish::find($data['dishId']);
                                if (!$dish) return;

                                $set('configuration.free_menu_title', $dish->title);
                                $set('configuration.free_menu_markdown', $dish->description_markdown);

                                \Filament\Notifications\Notification::make()
                                    ->title('✅ Menu filled from library!')
                                    ->body('You can edit the values if needed.')
                                    ->success()
                                    ->send();
                            }),
                    ]),
                ])
                ->columnSpanFull(),

            Forms\Components\Section::make('Notes for Chef')
                ->description('Add special instructions and notes')
                ->collapsible()
                ->schema([
                    Forms\Components\Repeater::make('chefNotes')
                        ->relationship('chefNotes')
                        ->schema([
                            Forms\Components\Textarea::make('note')
                                ->label('Note')
                                ->maxLength(1000)
                                ->required()
                                ->columnSpanFull(),

                            Forms\Components\Select::make('priority')
                                ->options([
                                    'low' => 'Low Priority',
                                    'medium' => 'Medium Priority',
                                    'high' => 'High Priority',
                                ])
                                ->default('medium'),

                            Forms\Components\Toggle::make('is_private')
                                ->label('Private Note')
                                ->default(false),
                        ])
                        ->defaultItems(0)
                        ->collapsible()
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),

            Forms\Components\Section::make('Shopping List')
                ->description('Items needed for this service')
                ->collapsible()
                ->schema([
                    Forms\Components\Group::make()
                        ->relationship('groceryList')
                        ->schema([
                            Forms\Components\Textarea::make('content_markdown')
                                ->label('Markdown Summary')
                                ->rows(4)
                                ->columnSpanFull(),

                            Forms\Components\Repeater::make('items')
                                ->relationship()
                                ->schema([
                                    Forms\Components\TextInput::make('item')
                                        ->label('Item Name')
                                        ->required()
                                        ->columnSpan('span 2'),

                                    Forms\Components\TextInput::make('quantity')
                                        ->label('Quantity')
                                        ->maxLength(255)
                                        ->columnSpan('span 1'),

                                    Forms\Components\TextInput::make('description')
                                        ->label('Notes')
                                        ->maxLength(255)
                                        ->columnSpan('span 3'),

                                    Forms\Components\Toggle::make('is_checked')
                                        ->label('Checked')
                                        ->default(false),
                                ])
                                ->columns(4)
                                ->defaultItems(0)
                                ->collapsible()
                                ->columnSpanFull(),
                        ])
                        ->columnSpanFull(),
                ])
                ->columnSpanFull(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(function ($query) {
                $user = auth()->user();
                // Chef solo ve servicios asignados a él
                return $query->where('assigned_chef_id', $user->id);
            })
            ->columns([
                Tables\Columns\TextColumn::make('order.order_number')
                    ->label('Order')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('service_number')
                    ->label('Service #')
                    ->sortable(),
                Tables\Columns\TextColumn::make('title')
                    ->label('Title')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->formatStateUsing(fn (string $state): string => OrderService::statusOptions()[$state] ?? $state),
                Tables\Columns\TextColumn::make('scheduled_at')
                    ->label('Scheduled')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options(OrderService::statusOptions()),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    // Sin Delete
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
            'index' => Pages\ListChefServices::route('/'),
            'edit' => Pages\EditChefService::route('/{record}/edit'),
        ];
    }
}
