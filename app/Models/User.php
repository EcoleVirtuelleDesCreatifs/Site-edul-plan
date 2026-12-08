<?php

namespace App\Models;

use App\Notifications\ReinitialisationMotDePasse;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    public const ROLES_EQUIPE = ['admin', 'analyste', 'conseiller', 'recouvrement', 'lecture'];

    protected $fillable = [
        'role', 'civilite', 'nom', 'prenoms', 'email', 'telephone', 'whatsapp', 'date_naissance', 'nationalite',
        'type_piece', 'numero_piece', 'expiration_piece', 'profession', 'commune', 'adresse', 'employeur', 'revenus',
        'notif_sms', 'notif_whatsapp', 'notif_email', 'notif_rappel', 'newsletter', 'pin', 'code_parrain', 'statut',
        'telephone_verified_at', 'email_verified_at', 'last_login_at', 'password',
    ];

    protected $hidden = ['password', 'remember_token', 'pin'];

    protected function casts(): array
    {
        return [
            'date_naissance' => 'date',
            'expiration_piece' => 'date',
            'telephone_verified_at' => 'datetime',
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'notif_sms' => 'boolean',
            'notif_whatsapp' => 'boolean',
            'notif_email' => 'boolean',
            'notif_rappel' => 'boolean',
            'newsletter' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /* ---------- Relations ---------- */
    public function enfants(): HasMany { return $this->hasMany(Enfant::class); }
    public function demandes(): HasMany { return $this->hasMany(Demande::class); }
    public function plans(): HasMany { return $this->hasMany(Plan::class); }
    public function paiements(): HasMany { return $this->hasMany(Paiement::class); }
    public function documents(): HasMany { return $this->hasMany(Document::class); }

    /* ---------- Attributs ---------- */
    protected function nomComplet(): Attribute
    {
        return Attribute::get(fn () => trim($this->prenoms.' '.mb_strtoupper($this->nom)));
    }

    protected function prenom(): Attribute
    {
        return Attribute::get(fn () => explode(' ', trim((string) $this->prenoms))[0] ?? '');
    }

    protected function initiales(): Attribute
    {
        return Attribute::get(fn () => initiales($this->prenoms.' '.$this->nom));
    }

    protected function roleLibelle(): Attribute
    {
        return Attribute::get(fn () => $this->role === 'parent' ? 'Compte parent' : (config('eduplan.roles.'.$this->role.'.libelle') ?? $this->role));
    }

    /* ---------- Rôles & droits ---------- */
    public function estStaff(): bool
    {
        return in_array($this->role, self::ROLES_EQUIPE, true);
    }

    public function estParent(): bool
    {
        return $this->role === 'parent';
    }

    public function peut(string $permission): bool
    {
        if ($this->role === 'admin') {
            return true;
        }

        return in_array($this->role, config("eduplan.permissions.$permission.roles", []), true);
    }

    public function scopeEquipe($q) { return $q->whereIn('role', self::ROLES_EQUIPE); }
    public function scopeParents($q) { return $q->where('role', 'parent'); }

    /* ---------- Notifications ---------- */
    public function routeNotificationForSms(): ?string
    {
        return $this->telephone;
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ReinitialisationMotDePasse($token));
    }

    /** Situation de la famille pour le back-office. */
    public function situation(): string
    {
        $plans = $this->relationLoaded('plans') ? $this->plans : $this->plans()->with('echeances')->get();
        if ($plans->isEmpty()) {
            return 'En étude';
        }
        foreach ($plans as $p) {
            if ($p->echeances->contains(fn ($e) => $e->estEnRetard())) {
                return 'En retard';
            }
        }

        return 'À jour';
    }
}
