# EDUPLAN · Plateforme Laravel · www.educplan.net

**Payer l'école étape par étape.** Site public, espace parent et back-office, pour les familles du **Burkina Faso** (siège : 227, avenue Yatenga, Centre, Ouagadougou · +226 06 63 48 48 · contact@educplan.net), développés en Laravel 11 à partir de la maquette EDUPLAN (Bootstrap 5, charte Bleu Confiance #0B2E6B, Vert Réussite #4A9E2F, Crème Karité #FBF6EC, police Nunito).

---

## 1. Installation (10 minutes)

Prérequis : PHP 8.2 ou plus (extensions `pdo_mysql`, `mbstring`, `gd`, `dom`, `intl`), Composer, MySQL 8 (ou MariaDB 10.6). Aucune compilation front n'est nécessaire : Bootstrap, les icônes, Chart.js et la police sont déjà dans `public/assets`.

```bash
cd eduplan
composer install
cp .env.example .env
php artisan key:generate
# créez la base « eduplan » puis renseignez DB_* dans .env
php artisan migrate --seed        # tables + établissements + équipe (+ données de démo si APP_ENV=local)
php artisan serve                 # http://localhost:8000
```

Test rapide sans MySQL : `DB_CONNECTION=sqlite` dans `.env`, puis `touch database/database.sqlite` avant `php artisan migrate --seed`.

### Comptes créés par le seeder

| Accès | Identifiant | Mot de passe |
|---|---|---|
| Back-office `/admin/connexion` | `admin@educplan.net` · `analyste@` · `conseil@` · `recouvrement@` (même domaine) | `EDUPLAN_SEED_PASSWORD` (par défaut `Eduplan@2026`) |
| Espace parent `/connexion` (démo) | `70 12 34 56` ou `issouf.ouedraogo@exemple.com` | idem · **code PIN : 1234** |

**Changez ces mots de passe dès la mise en ligne.** Le back-office demande à chaque connexion un code à 6 chiffres envoyé par e-mail. En local (`MAIL_MAILER=log`), le code s'affiche à l'écran et dans `storage/logs/laravel.log`. Il en va de même pour le code SMS d'inscription (`SMS_DRIVER=log`).

---

## 2. Ce qui fonctionne

### Site public (SEO complet)
- Accueil avec slider animé, **simulateur d'échéancier** (qui préremplit la demande), FAQ, contact.
- Pages Qui sommes-nous, Processus, Éligibilité (test interactif en 6 questions), mentions légales, confidentialité, CGU.
- Formulaire « Être rappelé » : enregistré, visible dans le back-office, e-mail d'alerte à l'équipe. Il est protégé contre les robots (champ piège et limite d'envois).
- **SEO** : titres et descriptions uniques par page, URL canoniques, balises Open Graph et Twitter avec image de partage (`og-eduplan.png`), données structurées JSON-LD (FinancialService, WebSite, FAQPage, BreadcrumbList), `sitemap.xml` et `robots.txt` dynamiques, `noindex` sur les espaces privés, redirections 301 des anciennes adresses `.html`, URL en français, cache navigateur et compression (`.htaccess`), manifest PWA. En dehors de la production (`APP_ENV` différent de `production`), tout le site est en `noindex` pour éviter l'indexation d'un site de test.

### Compte et espace parent
- Inscription en 5 étapes avec **vérification du téléphone par SMS** (code à 6 chiffres, expiration, limite d'essais), enfants multiples, mot de passe et **code PIN de paiement**.
- Connexion par téléphone ou e-mail, « rester connecté », mot de passe oublié par e-mail.
- **Demande de plan** en 5 étapes : choix d'un enfant enregistré, établissement (liste des partenaires), aperçu de l'échéancier en direct, dépôt des justificatifs (glisser-déposer, 5 Mo maximum, stockage privé), récapitulatif, envoi sans rechargement de la page.
- Tableau de bord, enfants, plans et échéances, suivi d'une demande (avec ajout de pièce si le dossier est incomplet), documents (envoi et remplacement), profil, mot de passe, PIN, préférences de notification.
- **Paiement par transfert** : le parent envoie le montant à **Orange Money +226 06 63 48 48** ou **Moov Money +226 60 43 69 69** (numéros affichés dans la fenêtre de paiement, avec bouton « Copier »), puis déclare le numéro d'envoi et la **référence de la transaction**, avec son PIN. L'équipe reçoit une alerte, vérifie sur le compte marchand, puis **confirme** (le reçu PDF part par e-mail et SMS) ou **rejette** avec un motif. Une même référence ne peut pas être déclarée deux fois. Le **reçu** s'affiche, s'imprime et se télécharge en PDF. Chaque reçu porte un lien de vérification d'authenticité (`/recu/verifier/…`).

### Back-office
- Tableau de bord : KPI, encaissé et prévu sur 6 mois (Chart.js), répartition des demandes, demandes à traiter, retards.
- **Demandes** : recherche, filtres, export CSV, fiche complète, score de risque indicatif, contrôle des pièces (valider, refuser, à renouveler), **validation avec ajustement du plan** (versements, fréquence, date), refus motivé, demande de pièce, note interne.
- Familles (fiche détaillée, appel, WhatsApp), paiements (filtres, vérification auprès de l'opérateur, reçus PDF, **encaissement manuel** : virement ou espèces), **retards et relances** (individuelles ou groupées, appel planifié, message WhatsApp prérempli).
- Établissements, demandes de rappel, équipe et rôles (invitation par e-mail, matrice des droits), paramètres, **journal d'activité**.
- 5 rôles : admin, analyste, conseiller, recouvrement, lecture seule. Les droits se règlent dans `config/eduplan.php`.

### Notifications et alertes
| Événement | Parent | Équipe |
|---|---|---|
| Compte créé | e-mail de bienvenue | journal |
| Demande envoyée / complétée | e-mail + SMS + alerte | e-mail + alerte |
| Demande validée (avec l'échéancier) / refusée / pièce manquante | e-mail + SMS + alerte | journal |
| Paiement réussi | e-mail **avec reçu PDF** + SMS + alerte | journal |
| Paiement échoué | e-mail + alerte | alerte |
| Rappel J-3, relance J+1 | e-mail + SMS (modèle modifiable) | — |
| Retard J+5 | — | liste des familles à appeler |
| Document validé ou refusé, invitation, code de connexion, réinitialisation | e-mail | — |

La cloche des deux espaces se met à jour toutes les 45 secondes et affiche les nouvelles alertes. Les préférences du parent (SMS, e-mail) sont respectées, sauf pour les messages essentiels (décisions, reçus, sécurité).

---

## 3. Mise en production

### Tâches planifiées (obligatoire)
```cron
* * * * * cd /chemin/vers/eduplan && php artisan schedule:run >> /dev/null 2>&1
```
- `eduplan:echeances` chaque jour à 8 h : retards, rappels, relances, appels à passer.
- `eduplan:paiements` toutes les 10 minutes : vérifie les transactions restées en attente.

### File d'attente (recommandée)
Mettez `QUEUE_CONNECTION=database` puis lancez en permanence `php artisan queue:work --tries=3` (Supervisor). Les e-mails et SMS partent alors en arrière-plan. Avec `sync`, ils partent immédiatement.

### E-mails
Dans `.env` : `MAIL_MAILER=smtp` et les accès de votre fournisseur (Brevo, Mailgun, LWS, OVH…). `EDUPLAN_ALERT_EMAIL` reçoit les alertes internes.

### Paiement mobile money
Par défaut (`PAYMENT_DRIVER=transfert`), les parents paient par transfert vers les numéros `EDUPLAN_ORANGE_MONEY` et `EDUPLAN_MOOV_MONEY` du `.env`, et l'équipe confirme chaque paiement dans Back-office › Paiements. Le menu affiche le nombre de paiements à vérifier.

**Option : paiement automatique avec CinetPay**
1. Créez un compte marchand CinetPay (Orange Money et Moov Money au Burkina Faso).
2. Dans `.env` : `PAYMENT_DRIVER=cinetpay`, `CINETPAY_API_KEY`, `CINETPAY_SITE_ID`, `CINETPAY_SECRET_KEY`.
3. L'URL de notification est envoyée automatiquement (`/paiement/notification/cinetpay`). Pour plus de sécurité, chaque notification est revérifiée auprès de l'API.

Pour changer d'agrégateur (PayDunya, Ligdicash, etc.), ajoutez une classe qui implémente `App\Services\Payment\PaymentGateway`, puis branchez-la dans `AppServiceProvider`.

Mode démo automatique (`PAYMENT_DRIVER=simulation`) : le paiement est confirmé après environ 3 secondes. **Un numéro se terminant par 99 simule un refus.**

### SMS
Numéros au format burkinabè (8 chiffres, envoyés en +226). `SMS_DRIVER=http` avec `SMS_HTTP_URL` et `SMS_HTTP_TOKEN` (POST JSON `{to, from, message}`). Pour un fournisseur au format différent (Orange SMS API, Infobip…), adaptez `app/Services/Sms/HttpSmsSender.php`.

### Hébergement mutualisé (LWS, o2switch…)
Faites pointer le domaine **www.educplan.net** sur le dossier `public/` et mettez `APP_URL=https://www.educplan.net` (indispensable pour le sitemap, les liens des e-mails et les balises canoniques). Lancez `php artisan storage:link` (facultatif), `php artisan config:cache`, `php artisan route:cache` et `php artisan view:cache`. Réglez `APP_ENV=production` et `APP_DEBUG=false`. Le site passe en HTTPS automatiquement.

---

## 4. À compléter par EDUPLAN
- Mentions légales (RCCM, IFU, hébergeur, directeur de publication) et validation juridique de la politique de confidentialité (loi n° 037-2026/ALP, ARCOD) et des CGU (`resources/views/legal/`).
- Établissements partenaires réels (ceux du seeder sont fictifs).
- Textes marqués `À VALIDER PAR EDUPLAN` dans `resources/views/public/` (histoire, équipe, liste des documents, critères).
- Coordonnées et réseaux sociaux : `.env` et `config/eduplan.php`.

## 5. Structure
```
app/Services/            Échéancier, demandes, paiements (CinetPay / simulation), reçus PDF, SMS, codes OTP
app/Notifications/       e-mails, SMS et alertes (famille et équipe)
app/Console/Commands/    rappels, relances et vérification des paiements
app/Http/Controllers/    site public, Auth, Famille (espace parent), Admin (back-office)
config/eduplan.php       rôles et droits, listes (classes, communes…), moyens de paiement, paramètres par défaut
resources/views/         Blade : public, auth, famille, admin, emails, pdf, legal
public/assets/           CSS de la charte, JS (simulateur, assistants, paiement, graphiques), images
```

Tests : `php artisan test`.
