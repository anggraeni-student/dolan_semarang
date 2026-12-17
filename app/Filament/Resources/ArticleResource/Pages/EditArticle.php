<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditArticle extends EditRecord
{
    protected static string $resource = ArticleResource::class;

    // FIX: sama seperti CreateArticle — jaga field wajib tetap terisi saat update,
    // dan normalisasi tag ke huruf besar agar konsisten dengan data lama.
    protected function mutateFormDataBeforeSave(array $data): array
    {
        $data['cover_image'] = $data['cover_image'] ?? 'images/kota-lama.jpg';
        $data['tag'] = strtoupper($data['tag'] ?? 'TIPS');

        return $data;
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\ViewAction::make(),
            Actions\DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return ArticleResource::getUrl('index');
    }
}
