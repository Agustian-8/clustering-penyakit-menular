<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DBDResource\Pages;
use App\Models\DBD;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Filament\Notifications\Notification;
use Filament\Forms\Components\Section;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\Filter;
use Illuminate\Database\Eloquent\Model;
use App\Exports\DBDExport;
use Maatwebsite\Excel\Facades\Excel;

class DBDResource extends Resource
{
    protected static ?string $model = DBD::class;

    protected static ?string $navigationIcon = 'heroicon-o-clipboard-document-list';

    protected static ?string $navigationLabel = 'Data DBD';

    protected static ?string $modelLabel = 'Data DBD';

    protected static ?string $pluralModelLabel = 'Data DBD';

    protected static ?string $navigationGroup = 'Data Penyakit';

    protected static ?string $description = 'Kelola data Demam Berdarah Dengue (DBD) secara efisien';

    protected static ?int $navigationSort = 2;

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::count();
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::count() > 0 ? 'success' : 'gray';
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
                
                Section::make('Data Statistik DBD')
                    ->description('Input data kasus dan kematian DBD')
                    ->icon('heroicon-o-chart-bar')
                    ->schema([
                        Forms\Components\Grid::make(3)
                            ->schema([
                                Forms\Components\TextInput::make('jumlah_puskesmas')
                                    ->label('Jumlah Puskesmas')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-building-office')
                                    ->helperText('Total puskesmas di wilayah ini'),
                                
                                Forms\Components\TextInput::make('jumlah_kasus')
                                    ->label('Jumlah Kasus DBD')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-user-group')
                                    ->helperText('Total kasus DBD yang tercatat'),
                                
                                Forms\Components\TextInput::make('jumlah_kematian')
                                    ->label('Jumlah Kematian')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->suffixIcon('heroicon-o-heart')
                                    ->helperText('Kasus kematian akibat DBD'),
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
                    ->description(fn (DBD $record) => "{$record->jumlah_puskesmas} Puskesmas")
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
                    ->description('Kasus DBD')
                    ->alignCenter(),
                
                Tables\Columns\TextColumn::make('jumlah_kematian')
                    ->label('KEMATIAN')
                    ->numeric()
                    ->sortable()
                    ->color('danger')
                    ->weight('bold')
                    ->icon('heroicon-o-heart')
                    ->iconColor('danger')
                    ->description('Meninggal')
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
                
                Filter::make('ada_kematian')
                    ->label('Ada Kematian')
                    ->query(fn (Builder $query): Builder => $query->where('jumlah_kematian', '>', 0))
                    ->indicator('Ada Kematian'),
            ])
            ->actions([
                Tables\Actions\ActionGroup::make([
                    Tables\Actions\ViewAction::make()
                        ->color('info')
                        ->icon('heroicon-o-eye')
                        ->size('sm'),
                    Tables\Actions\EditAction::make()
                        ->color('warning')
                        ->icon('heroicon-o-pencil-square')
                        ->size('sm'),
                    Tables\Actions\DeleteAction::make()
                        ->color('danger')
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
                            $fileName = 'data_dbd_selected_' . date('Y_m_d_His') . '.xlsx';
                            
                            return Excel::download(new DBDExport($records), $fileName);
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
            ->emptyStateHeading('Belum ada data DBD')
            ->emptyStateDescription('Mulai dengan menambahkan data DBD pertama Anda.')
            ->emptyStateIcon('heroicon-o-heart')
            ->emptyStateActions([
                Tables\Actions\Action::make('create')
                    ->label('Tambah Data DBD')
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
            'index' => Pages\ListDBDS::route('/'),
            'create' => Pages\CreateDBD::route('/create'),
            'edit' => Pages\EditDBD::route('/{record}/edit'),
            'view' => Pages\ViewDBD::route('/{record}'),
        ];
    }

    public static function getGlobalSearchResultDetails(Model $record): array
    {
        return [
            'Kabupaten/Kota' => $record->kabupaten_kota,
            'Total Kasus' => number_format($record->jumlah_kasus, 0, ',', '.'),
            'Kematian' => $record->jumlah_kematian,
        ];
    }

    public static function getGloballySearchableAttributes(): array
    {
        return ['kabupaten_kota'];
    }
}