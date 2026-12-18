<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Resources\Pages\ListRecords;

class ListArticles extends ListRecords
{
    protected static string $resource = ArticleResource::class;

    // MODERASI-ONLY: tanpa tombol "Tambah Artikel" di panel admin.
    // Artikel dibuat member lewat halaman publik /panduan/tulis.
    protected function getHeaderActions(): array
    {
        return [];
    }
}
