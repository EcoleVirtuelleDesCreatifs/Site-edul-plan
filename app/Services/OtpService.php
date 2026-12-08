<?php

namespace App\Services;

use App\Models\CodeOtp;
use Illuminate\Support\Facades\Hash;

/** Codes à usage unique : vérification du téléphone (SMS) et double authentification admin (e-mail). */
class OtpService
{
    public const DUREE_MINUTES = 10;
    public const TENTATIVES_MAX = 5;
    public const DELAI_RENVOI_SECONDES = 30;

    /** Génère un code ; renvoie null si un code a été émis il y a moins de 30 s. */
    public function generer(string $identifiant, string $usage): ?string
    {
        $recent = CodeOtp::where('identifiant', $identifiant)->where('usage', $usage)
            ->where('created_at', '>', now()->subSeconds(self::DELAI_RENVOI_SECONDES))->exists();
        if ($recent) {
            return null;
        }

        CodeOtp::where('identifiant', $identifiant)->where('usage', $usage)->whereNull('utilise_le')->delete();
        $code = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        CodeOtp::create([
            'identifiant' => $identifiant,
            'usage' => $usage,
            'code' => Hash::make($code),
            'expire_le' => now()->addMinutes(self::DUREE_MINUTES),
        ]);

        return $code;
    }

    public function verifier(string $identifiant, string $usage, string $code): bool
    {
        $otp = CodeOtp::where('identifiant', $identifiant)->where('usage', $usage)
            ->whereNull('utilise_le')->where('expire_le', '>', now())->latest()->first();

        if (! $otp || $otp->tentatives >= self::TENTATIVES_MAX) {
            return false;
        }
        if (! Hash::check(preg_replace('/\D/', '', $code), $otp->code)) {
            $otp->increment('tentatives');

            return false;
        }
        $otp->update(['utilise_le' => now()]);

        return true;
    }
}
