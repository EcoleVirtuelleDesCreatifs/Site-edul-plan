<?php

namespace App\Models;

use App\Support\Statut;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Plan extends Model
{
    protected $fillable = ['reference', 'demande_id', 'user_id', 'enfant_id', 'annee_scolaire', 'montant_scolarite', 'frais_service', 'montant_total', 'nb_echeances', 'statut'];

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function enfant(): BelongsTo { return $this->belongsTo(Enfant::class); }
    public function demande(): BelongsTo { return $this->belongsTo(Demande::class); }
    public function echeances(): HasMany { return $this->hasMany(Echeance::class)->orderBy('numero'); }
    public function paiements(): HasMany { return $this->hasMany(Paiement::class); }

    protected function statutLibelle(): Attribute
    {
        return Attribute::get(fn () => Statut::libelle(Statut::PLAN, $this->statut));
    }

    public function nbPayees(): int
    {
        return $this->echeances->where('statut', 'payee')->count();
    }

    public function montantPaye(): int
    {
        return (int) $this->echeances->where('statut', 'payee')->sum('montant');
    }

    public function resteAPayer(): int
    {
        return (int) $this->montant_total - $this->montantPaye();
    }

    public function prochaineEcheance(): ?Echeance
    {
        return $this->echeances->where('statut', '!=', 'payee')->sortBy('numero')->first();
    }

    public function pourcentage(): int
    {
        return $this->montant_total > 0 ? (int) round($this->montantPaye() / $this->montant_total * 100) : 0;
    }

    /** Recalcule le statut après un paiement. */
    public function actualiserStatut(): void
    {
        $this->load('echeances');
        if ($this->echeances->every(fn ($e) => $e->statut === 'payee')) {
            $this->update(['statut' => 'solde']);
        }
    }
}
