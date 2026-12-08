<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class Parametre extends Model
{
    protected $primaryKey = 'cle';
    public $incrementing = false;
    protected $keyType = 'string';
    protected $fillable = ['cle', 'valeur'];

    public static function tous(): array
    {
        return Cache::rememberForever('eduplan.parametres', function () {
            $defauts = config('eduplan.parametres', []);
            try {
                if (! Schema::hasTable('parametres')) {
                    return $defauts;
                }
                $base = static::pluck('valeur', 'cle')->map(fn ($v) => json_decode($v, true))->all();
            } catch (\Throwable) {
                $base = [];
            }

            return array_merge($defauts, $base);
        });
    }

    public static function lire(string $cle, mixed $defaut = null): mixed
    {
        return static::tous()[$cle] ?? $defaut;
    }

    public static function ecrire(array $valeurs): void
    {
        foreach ($valeurs as $cle => $valeur) {
            static::updateOrCreate(['cle' => $cle], ['valeur' => json_encode($valeur, JSON_UNESCAPED_UNICODE)]);
        }
        Cache::forget('eduplan.parametres');
    }
}
