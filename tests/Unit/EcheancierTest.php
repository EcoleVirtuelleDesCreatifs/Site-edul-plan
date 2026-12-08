<?php

namespace Tests\Unit;

use App\Services\Echeancier;
use Carbon\Carbon;
use PHPUnit\Framework\TestCase;

class EcheancierTest extends TestCase
{
    public function test_le_total_est_reparti_et_le_dernier_versement_absorbe_l_ecart(): void
    {
        $l = Echeancier::calculer(300050, 4, Carbon::parse('2026-09-05'), 2);
        $this->assertCount(4, $l);
        $this->assertSame(75000, $l[0]['montant']);
        $this->assertSame(75050, $l[3]['montant']);
        $this->assertSame(300050, array_sum(array_column($l, 'montant')));
        $this->assertSame('2027-03-05', $l[3]['date']->toDateString());
    }

    public function test_pas_de_debordement_en_fin_de_mois(): void
    {
        $l = Echeancier::calculer(100000, 2, Carbon::parse('2027-01-31'), 1);
        $this->assertSame('2027-02-28', $l[1]['date']->toDateString());
    }
}
