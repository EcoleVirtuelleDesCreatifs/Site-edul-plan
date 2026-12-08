<?php

namespace App\Models;

use App\Support\Statut;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Demande extends Model
{
    protected $fillable = [
        'reference', 'user_id', 'enfant_id', 'etablissement_id', 'etablissement_nom', 'etablissement_commune', 'annee_scolaire',
        'classe', 'lien', 'frais_scolarite', 'frais_annexes', 'montant_total', 'nb_versements', 'frequence',
        'date_premier_versement', 'moyen_prefere', 'statut', 'message_famille', 'note_interne', 'traite_par', 'traite_le',
    ];

    protected function casts(): array
    {
        return ['date_premier_versement' => 'date', 'traite_le' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function enfant(): BelongsTo { return $this->belongsTo(Enfant::class); }
    public function etablissement(): BelongsTo { return $this->belongsTo(Etablissement::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }
    public function plan(): HasOne { return $this->hasOne(Plan::class); }
    public function traitePar(): BelongsTo { return $this->belongsTo(User::class, 'traite_par'); }

    protected function statutLibelle(): Attribute
    {
        return Attribute::get(fn () => Statut::libelle(Statut::DEMANDE, $this->statut));
    }

    public function estTraitable(): bool
    {
        return in_array($this->statut, ['en_etude', 'incomplete'], true);
    }

    public function scopeATraiter($q) { return $q->whereIn('statut', ['en_etude', 'incomplete']); }

    /** Numéro unique « DEM-2026-10482 ». */
    public static function nouvelleReference(): string
    {
        do {
            $ref = 'DEM-'.now()->year.'-'.random_int(10000, 99999);
        } while (static::where('reference', $ref)->exists());

        return $ref;
    }

    public function numero(): string
    {
        return substr($this->reference, 4);
    }
}
