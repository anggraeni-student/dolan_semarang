<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateArticle extends CreateRecord
{
    protected static string $resource = ArticleResource::class;

    // FIX: sebelum simpan, isi otomatis field yang di-skema wajib tapi boleh kosong
    // (cover_image, tag, read_minutes, likes) supaya tidak gagal INSERT ke database.
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['cover_image'] = $data['cover_image'] ?? 'images/kota-lama.jpg';
        $data['tag'] = strtoupper($data['tag'] ?? 'TIPS');
        $data['read_minutes'] = $data['read_minutes'] ?? 5;
        $data['likes'] = $data['likes'] ?? 0;
        $data['is_featured'] = $data['is_featured'] ?? false;

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return ArticleResource::getUrl('index');
    }
}
