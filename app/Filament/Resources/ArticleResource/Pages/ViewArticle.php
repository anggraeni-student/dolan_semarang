<?php

namespace App\Filament\Resources\ArticleResource\Pages;

use App\Filament\Resources\ArticleResource;
use Filament\Actions;
use Filament\Resources\Pages\ViewRecord;

class ViewArticle extends ViewRecord
{
    protected static string $resource = ArticleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            // MODERASI-ONLY: hanya Delete di sini — tanpa EditAction.
            // Mengedit artikel adalah hak pemiliknya (member) lewat /panduan/{slug}/edit.
            Actions\DeleteAction::make(),
        ];
    }
}
