<?php

namespace App\Models;

use App\Support\Statut;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Etablissement extends Model
{
    protected $fillable = ['nom', 'slug', 'commune', 'niveau', 'statut', 'contact_nom', 'contact_telephone', 'contact_email', 'notes'];

    protected static function booted(): void
    {
        static::saving(function (Etablissement $e) {
            if (! $e->slug || $e->isDirty('nom')) {
                $base = Str::slug($e->nom);
                $slug = $base;
                $i = 2;
                while (static::where('slug', $slug)->where('id', '!=', $e->id ?? 0)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $e->slug = $slug;
            }
        });
    }

    public function enfants(): HasMany { return $this->hasMany(Enfant::class); }
    public function demandes(): HasMany { return $this->hasMany(Demande::class); }

    public function scopePartenaires($q) { return $q->where('statut', 'partenaire'); }

    protected function statutLibelle(): Attribute
    {
        return Attribute::get(fn () => Statut::libelle(Statut::ETABLISSEMENT, $this->statut));
    }

    public function estPartenaire(): bool
    {
        return $this->statut === 'partenaire';
    }

    /** Retrouve un établissement à partir du nom saisi (« Lycée X (partenaire) » accepté). */
    public static function trouver(?string $nom): ?self
    {
        $nom = trim(preg_replace('/\s*\(partenaire\)\s*$/iu', '', (string) $nom));

        return $nom === '' ? null : static::whereRaw('LOWER(nom) = ?', [mb_strtolower($nom)])->first();
    }
}
