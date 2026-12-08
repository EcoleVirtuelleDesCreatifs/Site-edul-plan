<?php

namespace App\Notifications;

use App\Channels\SmsChannel;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

/**
 * Base des notifications EDUPLAN : alerte dans l'espace (base de données), e-mail aux couleurs de la marque, SMS.
 * Les préférences du destinataire (notif_email, notif_sms) sont respectées, sauf pour les messages essentiels.
 */
abstract class NotificationEduplan extends Notification implements ShouldQueue
{
    use Queueable;

    /** Un message essentiel (sécurité, décision sur un dossier, reçu) part par e-mail même si les e-mails sont désactivés. */
    protected bool $essentiel = false;

    protected bool $avecSms = false;

    public function via(object $notifiable): array
    {
        $canaux = [];
        if (method_exists($this, 'toArray')) {
            $canaux[] = 'database';
        }
        if (method_exists($this, 'toMail') && ($notifiable->email ?? null) && ($this->essentiel || ($notifiable->notif_email ?? true))) {
            $canaux[] = 'mail';
        }
        if ($this->avecSms && method_exists($this, 'toSms') && ($notifiable->telephone ?? null) && ($notifiable->notif_sms ?? false)) {
            $canaux[] = SmsChannel::class;
        }

        return $canaux;
    }

    /**
     * Construit un e-mail EDUPLAN.
     * $o : titre, intro (array), lignes [[libellé, valeur]], echeancier [[date, montant, statut]], bouton [texte, url], fin (array), alerte (string)
     */
    protected function courriel(object $notifiable, string $sujet, array $o): MailMessage
    {
        return (new MailMessage)
            ->subject($sujet.' · EDUPLAN')
            ->view(['emails.notification', 'emails.notification-texte'], array_merge([
                'prenom' => $notifiable->prenom ?? null,
                'titre' => $sujet,
                'intro' => [],
                'lignes' => [],
                'echeancier' => [],
                'bouton' => null,
                'fin' => [],
                'alerte' => null,
            ], $o));
    }
}
