<?php

namespace App\Models;

use App\Support\Statut;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Document extends Model
{
    protected $fillable = ['user_id', 'demande_id', 'enfant_id', 'type', 'libelle', 'chemin', 'nom_original', 'mime', 'taille', 'statut', 'commentaire'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function demande(): BelongsTo { return $this->belongsTo(Demande::class); }
    public function enfant(): BelongsTo { return $this->belongsTo(Enfant::class); }

    protected function statutLibelle(): Attribute
    {
        return Attribute::get(fn () => Statut::libelle(Statut::DOCUMENT, $this->statut));
    }

    protected function tailleLisible(): Attribute
    {
        return Attribute::get(fn () => $this->taille >= 1048576 ? round($this->taille / 1048576, 1).' Mo' : max(1, round($this->taille / 1024)).' Ko');
    }
}
