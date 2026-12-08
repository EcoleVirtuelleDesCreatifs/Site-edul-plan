<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Journal extends Model
{
    protected $table = 'journal';

    protected $fillable = ['user_id', 'action', 'description', 'icone', 'sujet_type', 'sujet_id', 'ip'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function sujet(): MorphTo { return $this->morphTo(); }

    /** Trace une action dans le journal d'activité du back-office. */
    public static function noter(string $action, string $description, string $icone = 'bi-dot text-bleu', ?Model $sujet = null): self
    {
        return static::create([
            'user_id' => auth()->id(),
            'action' => $action,
            'description' => $description,
            'icone' => $icone,
            'sujet_type' => $sujet?->getMorphClass(),
            'sujet_id' => $sujet?->getKey(),
            'ip' => request()?->ip(),
        ]);
    }
}
