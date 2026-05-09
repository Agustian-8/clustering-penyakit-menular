<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MalariaResource\Pages;
use App\Models\Malaria;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Model;
use App\Exports\MalariaExport;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\Eloquent\Collection;

class MalariaResource extends Resource
{
    protected static ?string $model = Malaria::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document';

    protected static ?string $navigationLabel = 'Data Malaria';

    protected static ?string $modelLabel = 'Data Malaria';

    protected static ?string $pluralModelLabel = 'Data Malaria';

    protected static ?string $navigationGroup = 'Data Penyakit';

    protected static ?string $description = 'Kelola data Malaria secara efisien';

    protected static ?int $navigationSort = 1;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 0 ? 'primary' : 'gray';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Informasi Wilayah')
                    ->description('Data wilayah kabupaten/kota')
                    ->icon('heroicon-o-map-pin')
                    ->schema([
                        Forms\Components\TextInput::make('kabupaten_kota')
                            ->label('Kabupaten/Kota')
                            ->required()
                            ->maxLength(255)
                            ->placeholder('Contoh: Kab. Sambas')
                            ->columnSpanFull(),
                    ]),
                
                Section::make('Data Statistik Malaria')
                    ->description('Input data kasus dan pemeriksaan Malaria')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('jumlah_puskesmas')
                                    ->label('Jumlah Puskesmas')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-building-office')
                                    ->helperText('Total puskesmas di wilayah ini'),
                                
                                Forms\Components\TextInput::make('jumlah_kasus')
                                    ->label('Jumlah Kasus Malaria')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-user-group')
                                    ->helperText('Total kasus Malaria yang tercatat'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('mikroskopis')
                                    ->label('Pemeriksaan Mikroskopis')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-magnifying-glass')
                                    ->helperText('Jumlah pemeriksaan mikroskopis'),
                                
                                Forms\Components\TextInput::make('rapid_diagnostic_test')
                                    ->label('Rapid Diagnostic Test')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-bolt')
                                    ->helperText('Jumlah test RDT'),
                            ]),
                        
                        Forms\Components\Grid::make(2)
                            ->schema([
                                Forms\Components\TextInput::make('positif_malaria')
                                    ->label('Positif Malaria')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-exclamation-triangle')
                                    ->helperText('Kasus konfirmasi positif'),
                                
                                Forms\Components\TextInput::make('pengobatan_standar')
                                    ->label('Pengobatan Standar')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-heart')
                                    ->helperText('Pasien mendapat pengobatan standar'),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kabupaten_kota')
                    ->label('WILAYAH')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Malaria $record) => "{$record->jumlah_puskesmas} Puskesmas")
                    ->icon('heroicon-o-map-pin')
                    ->iconColor('primary'),
                    // ->size('lg'),
                
                Tables\Columns\TextColumn::make('jumlah_kasus')
                    ->label('TOTAL KASUS')
                    ->numeric()
                    ->sortable()
                    ->weight('bold')
                    ->color('primary')
                    ->icon('heroicon-o-chart-bar')
                    ->iconColor('primary')
                    ->description('Kasus Malaria')
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('positif_malaria')
                    ->label('POSITIF')
                    ->numeric()
                    ->sortable()
                    ->color('danger')
                    ->weight('bold')
                    ->icon('heroicon-o-exclamation-triangle')
                    ->iconColor('danger')
                    ->description('Konfirmasi')
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('pengobatan_standar')
                    ->label('PENGOBATAN')
                    ->numeric()
                    ->sortable()
                    ->color('success')
                    ->weight('bold')
                    ->icon('heroicon-o-check-badge')
                    ->iconColor('success')
                    ->description('Standar')
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('created_at')
                    ->label('DITAMBAHKAN')
                    ->since()
                    ->color('gray')
                    ->size('sm')
                    ->icon('heroicon-o-calendar')
                    ->iconColor('gray')
                    ->alignCenter()
                    ->toggleable(isToggledHiddenByDefault: false),
            ])
            ->defaultSort('jumlah_kasus', 'desc')
            ->filters([
                SelectFilter::make('kabupaten_kota')
                    ->label('Filter Kabupaten/Kota')
                    ->searchable()
                    ->preload()
                    ->multiple()
                    ->indicator('Kabupaten/Kota'),
                
                Filter::make('kasus_tinggi')
                    ->label('Kasus Tinggi (≥ 1000)')
                    ->query(fn (Builder $query): Builder => $query->where('jumlah_kasus', '>=', 1000))
                    ->indicator('Kasus Tinggi'),
                
                Filter::make('ada_positif')
                    ->label('Ada Kasus Positif')
                    ->query(fn (Builder $query): Builder => $query->where('positif_malaria', '>', 0))
                    ->indicator('Ada Positif'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->color('blue')
                        ->icon('heroicon-o-eye')
                        ->size('sm'),
                    Tables\Actions\EditAction::make()
                        ->color('emerald')
                        ->icon('heroicon-o-pencil-square')
                        ->size('sm'),
                    Tables\Actions\DeleteAction::make()
                        ->color('red')
                        ->icon('heroicon-o-trash')
                        ->size('sm'),
                ])
                ->label('Aksi')
                ->icon('heroicon-o-cog-6-tooth')
                ->size('sm')
                ->button()
                ->color('gray'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                        ->icon('heroicon-o-trash')
                        ->requiresConfirmation(),
                    
                    Tables\Actions\BulkAction::make('export_selected')
                        ->label('Export Selected')
                        ->icon('heroicon-o-arrow-down-tray')
                        ->action(function (Collection $records) {
                            $fileName = 'data_malaria_selected_' . date('Y_m_d_His') . '.xlsx';
                            
                            return Excel::download(new MalariaExport($records), $fileName);
                        })
                        ->after(function () {
                            Notification::make()
                                ->title('Export Berhasil!')
                                ->body('Data terpilih berhasil diexport.')
                                ->success()
                                ->send();
                        }),
                ]),
            ])
            ->emptyStateHeading('Belum ada data Malaria')
            ->emptyStateDescription('Mulai dengan menambahkan data Malaria pertama Anda.')
            ->emptyStateIcon('heroicon-o-bug-ant')
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Tambah Data Malaria')
                    ->url(static::getUrl('create'))
                    ->icon('heroicon-o-plus')
                    ->button(),
            ])
            // ->deferLoading()
            ->striped()
            ->persistFiltersInSession()
            ->persistSearchInSession()
            ->paginated([10, 25, 50, 100]);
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
            'index' => Pages\ListMalarias::route('/'),
            'create' => Pages\CreateMalaria::route('/create'),
            'edit' => Pages\EditMalaria::route('/{record}/edit'),
            'view' => Pages\ViewMalaria::route('/{record}'),
        ];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Kabupaten/Kota' => $record->kabupaten_kota,
            'Total Kasus' => number_format($record->jumlah_kasus, 0, ',', '.'),
            'Positif' => $record->positif_malaria,
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['kabupaten_kota'];
    }
}