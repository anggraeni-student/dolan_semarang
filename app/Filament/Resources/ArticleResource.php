<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Actions;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;

class ArticleResource extends Resource
{
    protected static ?string $model = Article::class;

    protected static \BackedEnum|string|null $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Artikel Panduan';

    protected static ?string $modelLabel = 'artikel';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten';

    public static function getNavigationBadge(): ?string
    {
        return (string) Article::count();
    }

    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->schema([
                // Judul: auto-generate slug saat diketik (bebas kapital/kecil — slug tetap dibuat otomatis)
                TextInput::make('title')->label('Judul')->required()->maxLength(200)
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn ($state, callable $set) => $set('slug', \Illuminate\Support\Str::slug($state))),
                TextInput::make('slug')->label('Slug URL')->required()->maxLength(220)->unique(ignoreRecord: true)
                    ->helperText('Auto dari judul, bisa diedit. Harus unik.'),
                Select::make('author_id')->label('Penulis')
                    ->relationship('author', 'name')->searchable()->preload()->required(),

                // FIX: tag jadi pilihan tetap (bukan teks bebas) supaya tidak gagal simpan
                // saat dikosongkan/salah ketik — salah satu pemicu error 500 sebelumnya.
                Select::make('tag')->label('Tag')
                    ->options([
                        'ITINERARY' => 'ITINERARY',
                        'TIPS' => 'TIPS',
                        'SEJARAH' => 'SEJARAH',
                        'KULINER' => 'KULINER',
                        'KELUARGA' => 'KELUARGA',
                        'NONGKRONG' => 'NONGKRONG',
                    ])
                    ->required()
                    ->searchable(),

                // FIX: cover_image tidak lagi wajib diisi manual — default cover tersedia,
                // admin bisa isi path lain atau lewat kosong (form member yang unggah foto).
                TextInput::make('cover_image')->label('Path Cover')
                    ->placeholder('images/kota-lama.jpg')
                    ->helperText('Relatif ke public/, contoh: images/panduan-bromo.jpg. Kosongkan untuk cover default.'),

                Textarea::make('excerpt')->label('Ringkasan')->rows(2)->required(),
                TextInput::make('read_minutes')->label('Menit Baca')->numeric()->default(5)->min(1),
                TextInput::make('likes')->label('Suka')->numeric()->default(0),
                Toggle::make('is_featured')->label('Artikel Unggulan')->default(false),
            ]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                // FIX pencarian kapital/kecil/acak: ->searchable() pada TextColumn
                // otomatis pakai LOWER() di query builder Laravel (case-insensitive).
                TextColumn::make('title')->label('Judul')->searchable()->sortable()->limit(45),
                TextColumn::make('tag')->label('Tag')->badge()->color('primary')->sortable(),
                TextColumn::make('author.name')->label('Penulis')->searchable()->sortable(),
                TextColumn::make('read_minutes')->label('Baca (mnt)')->sortable(),
                TextColumn::make('likes')->label('Suka')->sortable(),
                ToggleColumn::make('is_featured')->label('Unggulan'),
                TextColumn::make('updated_at')->label('Diubah')->since()->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('tag')->label('Tag')
                    ->options(fn () => Article::query()->distinct()->pluck('tag', 'tag')->all()),
                Tables\Filters\TernaryFilter::make('is_featured')->label('Unggulan'),
            ])
            ->actions([
                // FIX UTAMA ERROR 500: tambah tombol Edit + View di tabel,
                // dan pastikan halamannya terdaftar di getPages() di bawah.
                Actions\EditAction::make(),
                Actions\ViewAction::make(),
                Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Actions\BulkActionGroup::make([
                    Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('updated_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListArticles::route('/'),
            'create' => Pages\CreateArticle::route('/create'),
            'view' => Pages\ViewArticle::route('/{record}'),
            // FIX UTAMA ERROR 500: halaman edit sebelumnya TIDAK didaftarkan di sini,
            // padahal file Pages/EditArticle.php sudah ada. Akibatnya rute /admin/articles/{record}/edit
            // tidak terdaftar → error 500/404 saat menekan tombol Edit.
            'edit' => Pages\EditArticle::route('/{record}/edit'),
        ];
    }
}
