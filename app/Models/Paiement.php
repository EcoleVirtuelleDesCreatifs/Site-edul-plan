<?php

namespace App\Models;

use App\Support\Statut;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class Paiement extends Model
{
    protected $fillable = [
        'reference', 'recu_numero', 'user_id', 'plan_id', 'echeance_id', 'montant', 'moyen', 'telephone', 'statut',
        'operateur_reference', 'passerelle', 'message', 'donnees', 'enregistre_par', 'paye_le',
    ];

    protected function casts(): array
    {
        return ['donnees' => 'array', 'paye_le' => 'datetime'];
    }

    public function user(): BelongsTo { return $this->belongsTo(User::class); }
    public function plan(): BelongsTo { return $this->belongsTo(Plan::class); }
    public function echeance(): BelongsTo { return $this->belongsTo(Echeance::class); }
    public function enregistrePar(): BelongsTo { return $this->belongsTo(User::class, 'enregistre_par'); }

    protected function statutLibelle(): Attribute
    {
        return Attribute::get(fn () => Statut::libelle(Statut::PAIEMENT, $this->statut));
    }

    protected function moyenLibelle(): Attribute
    {
        return Attribute::get(fn () => config('eduplan.moyens.'.$this->moyen.'.libelle', $this->moyen));
    }

    public static function nouvelleReference(): string
    {
        return 'TX'.now()->format('ymdHis').strtoupper(Str::random(6));
    }

    /** Attribue un numéro de reçu séquentiel « RC-000231 ». */
    public function attribuerRecu(): void
    {
        if ($this->recu_numero) {
            return;
        }
        DB::transaction(function () {
            $dernier = static::whereNotNull('recu_numero')->lockForUpdate()->orderByDesc('recu_numero')->value('recu_numero');
            $n = $dernier ? ((int) substr($dernier, 3)) + 1 : 1;
            $this->forceFill(['recu_numero' => 'RC-'.str_pad((string) $n, 6, '0', STR_PAD_LEFT)])->save();
        });
    }

    /** Empreinte permettant de vérifier l'authenticité d'un reçu imprimé. */
    public function empreinte(): string
    {
        return substr(hash_hmac('sha256', $this->recu_numero.'|'.$this->montant.'|'.$this->paye_le?->timestamp, config('app.key')), 0, 12);
    }

    public function urlVerification(): string
    {
        return route('recu.verifier', ['numero' => $this->recu_numero, 'c' => $this->empreinte()]);
    }
}
