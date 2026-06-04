<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class WikiRevision extends Model
{
    protected $fillable = ['wiki_article_id', 'user_id', 'content', 'version'];

    public function article(): BelongsTo
    {
        return $this->belongsTo(WikiArticle::class, 'wiki_article_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
