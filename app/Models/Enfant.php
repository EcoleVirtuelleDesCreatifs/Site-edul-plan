<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Enfant extends Model
{
    public const COULEURS = ['#4A9E2F', '#0B2E6B', '#3C5889', '#2F7A1B', '#B7791F', '#7A4FA3'];

    protected $fillable = ['user_id', 'etablissement_id', 'nom', 'prenoms', 'date_naissance', 'sexe', 'classe', 'etablissement_nom', 'lien', 'matricule', 'couleur'];

    protected function casts(): array
    {
        return ['date_naissance' => 'date'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function etablissement(): BelongsTo { return $this->belongsTo(Etablissement::class); }
    public function plans(): HasMany { return $this->hasMany(Plan::class); }
    public function demandes(): HasMany { return $this->hasMany(Demande::class); }

    protected function nomComplet(): Attribute
    {
        return Attribute::get(fn () => trim($this->prenoms.' '.mb_strtoupper($this->nom)));
    }

    protected function initiales(): Attribute
    {
        return Attribute::get(fn () => initiales($this->prenoms.' '.$this->nom));
    }

    protected function ecole(): Attribute
    {
        return Attribute::get(fn () => $this->etablissement?->nom ?? $this->etablissement_nom ?? '—');
    }

    public static function couleurPour(int $rang): string
    {
        return self::COULEURS[$rang % count(self::COULEURS)];
    }
}
