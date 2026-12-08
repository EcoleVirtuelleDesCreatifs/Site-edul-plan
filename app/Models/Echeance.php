<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Echeance extends Model
{
    protected $fillable = ['plan_id', 'numero', 'date_echeance', 'montant', 'statut', 'payee_le', 'rappel_envoye_at', 'relance_envoyee_at', 'nb_relances', 'appel_planifie_at'];

    protected function casts(): array
    {
        return [
            'date_echeance' => 'date',
            'payee_le' => 'datetime',
            'rappel_envoye_at' => 'datetime',
            'relance_envoyee_at' => 'datetime',
            'appel_planifie_at' => 'datetime',
        ];
    }

    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
    public function paiements(): HasMany { return $this->hasMany(Paiement::class); }

    public function paiementReussi(): ?Paiement
    {
        return $this->paiements()->where('statut', 'reussi')->latest('paye_le')->first();
    }

    /** Paiement par transfert déclaré par la famille et pas encore vérifié. */
    public function paiementEnVerification(): ?Paiement
    {
        $liste = $this->relationLoaded('paiements') ? $this->paiements : $this->paiements()->get();

        return $liste->first(fn ($p) => $p->statut === 'en_attente');
    }

    public function estPayee(): bool
    {
        return $this->statut === 'payee';
    }

    public function estEnRetard(): bool
    {
        return ! $this->estPayee() && $this->date_echeance->lt(today());
    }

    public function joursRetard(): int
    {
        return $this->estEnRetard() ? (int) $this->date_echeance->diffInDays(today()) : 0;
    }

    public function joursRestants(): int
    {
        return (int) today()->diffInDays($this->date_echeance, false);
    }

    /** Libellé affiché : Payée / En retard / Prochaine / À venir. */
    public function libelle(?Echeance $prochaine = null): string
    {
        if ($this->estPayee()) {
            return 'Payée';
        }
        if ($this->paiementEnVerification()) {
            return 'En vérification';
        }
        if ($this->estEnRetard()) {
            return 'En retard';
        }

        return $prochaine && $prochaine->id === $this->id ? 'Prochaine' : 'À venir';
    }

    /** Classe CSS de la ligne d'étapes (ok / cours / avenir). */
    public function etat(?Echeance $prochaine = null): string
    {
        if ($this->estPayee()) {
            return 'ok';
        }

        return $prochaine && $prochaine->id === $this->id ? 'cours' : 'avenir';
    }

    public function scopeImpayees($q) { return $q->where('statut', '!=', 'payee'); }
}
