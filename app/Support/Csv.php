<?php

namespace App\Support;

use Symfony\Component\HttpFoundation\StreamedResponse;

/** Export CSV compatible Excel (séparateur « ; », BOM UTF-8). */
class Csv
{
    public static function telecharger(string $nom, array $entetes, iterable $lignes): StreamedResponse
    {
        return response()->streamDownload(function () use ($entetes, $lignes) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $entetes, ';');
            foreach ($lignes as $l) {
                fputcsv($out, $l, ';');
            }
            fclose($out);
        }, $nom.'-'.now()->format('Y-m-d').'.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
