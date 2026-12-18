<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Article extends Model
{
    protected $fillable = [
        'slug', 'title', 'tag', 'cover_image', 'excerpt',
        'author_id', 'read_minutes', 'likes', 'is_featured',
    ];

    protected $casts = ['is_featured' => 'boolean'];

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** ID pemilik konten — dipakai alur laporan/moderasi
     *  (ReportController cek "tidak bisa melaporkan konten sendiri", ModerationController
     *  kirim peringatan ke penulis saat kontennya ditindak). */
    public function authorId(): int
    {
        return (int) $this->author_id;
    }
}
