<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArticleResource\Pages;
use App\Models\Article;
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

    protected static ?string $navigationLabel = 'Moderasi Artikel';

    protected static ?string $modelLabel = 'artikel';

    protected static \UnitEnum|string|null $navigationGroup = 'Konten';

    public static function getNavigationBadge(): ?string
    {
        return (string) Article::count();
    }

    // Panel admin = MODERASI saja: admin tidak membuat/mengedit artikel.
    // Menulis & mengedit artikel dilakukan member lewat halaman /panduan (CRUD member).
    // Form dibiarkan kosong supaya tombol Create/Edit tidak muncul di panel.
    public static function form(\Filament\Schemas\Schema $schema): \Filament\Schemas\Schema
    {
        return $schema
            ->schema([]);
    }

    public static function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->columns([
                // Pencarian kapital/kecil/acak: ->searchable() di TextColumn
                // otomatis LOWER() (case-insensitive).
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
                // MODERASI: admin hanya bisa melihat & menghapus artikel.
                // Tanpa EditAction — mengedit adalah hak pemilik artikel (member) di /panduan/{slug}/edit.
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
            'view' => Pages\ViewArticle::route('/{record}'),
            // CATATAN: halaman create/edit sengaja TIDAK didaftarkan —
            // panel admin khusus moderasi (lihat & hapus), bukan penulisan.
        ];
    }
}
