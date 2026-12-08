<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\AdminConnexionController;
use App\Http\Controllers\Auth\ConnexionController;
use App\Http\Controllers\Auth\InscriptionController;
use App\Http\Controllers\Auth\MotDePasseController;
use App\Http\Controllers\DemandeController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Famille;
use App\Http\Controllers\PaiementWebhookController;
use Illuminate\Support\Facades\Route;

/* ------------------------------------------------------------------ Site public */
Route::controller(PageController::class)->group(function () {
    Route::get('/', 'accueil')->name('home');
    Route::get('/qui-sommes-nous', 'aPropos')->name('a-propos');
    Route::get('/processus', 'processus')->name('processus');
    Route::get('/eligibilite', 'eligibilite')->name('eligibilite');
    Route::get('/mentions-legales', 'legal')->defaults('page', 'mentions')->name('legal.mentions');
    Route::get('/confidentialite', 'legal')->defaults('page', 'confidentialite')->name('legal.confidentialite');
    Route::get('/conditions-generales', 'legal')->defaults('page', 'cgu')->name('legal.cgu');
    Route::post('/contact', 'contact')->middleware('throttle:formulaires')->name('contact.store');
    Route::get('/sitemap.xml', 'sitemap')->name('sitemap');
    Route::get('/robots.txt', 'robots');
    Route::get('/recu/verifier/{numero}', 'verifierRecu')->name('recu.verifier');
});

// Anciennes adresses de la maquette (.html) => redirections permanentes (SEO)
foreach (['index' => '/', 'a-propos' => '/qui-sommes-nous', 'processus' => '/processus', 'eligibilite' => '/eligibilite', 'demande' => '/faire-une-demande',
    'inscription' => '/inscription', 'connexion' => '/connexion', 'espace-parent' => '/espace'] as $ancien => $nouveau) {
    Route::permanentRedirect("/$ancien.html", $nouveau);
}
Route::permanentRedirect('/admin/index.html', '/admin');
Route::permanentRedirect('/admin/connexion.html', '/admin/connexion');

/* ------------------------------------------------------------------ Demande de plan */
Route::get('/faire-une-demande', [DemandeController::class, 'create'])->name('demande.create');
Route::post('/faire-une-demande', [DemandeController::class, 'store'])->middleware(['auth', 'parent', 'throttle:formulaires'])->name('demande.store');

/* ------------------------------------------------------------------ Comptes parents */
Route::middleware('guest')->group(function () {
    Route::get('/connexion', [ConnexionController::class, 'create'])->name('login');
    Route::post('/connexion', [ConnexionController::class, 'store'])->middleware('throttle:connexion');

    Route::get('/inscription', [InscriptionController::class, 'create'])->name('register');
    Route::post('/inscription', [InscriptionController::class, 'store'])->middleware('throttle:formulaires');
    Route::post('/inscription/code', [InscriptionController::class, 'envoyerCode'])->middleware('throttle:otp')->name('register.otp');
    Route::post('/inscription/code/verifier', [InscriptionController::class, 'verifierCode'])->middleware('throttle:connexion')->name('register.otp.verify');

    Route::get('/mot-de-passe/oublie', [MotDePasseController::class, 'demande'])->name('password.request');
    Route::post('/mot-de-passe/oublie', [MotDePasseController::class, 'envoyer'])->middleware('throttle:formulaires')->name('password.email');
    Route::get('/mot-de-passe/reinitialiser/{token}', [MotDePasseController::class, 'formulaire'])->name('password.reset');
    Route::post('/mot-de-passe/reinitialiser', [MotDePasseController::class, 'enregistrer'])->name('password.update');
});
Route::post('/deconnexion', [ConnexionController::class, 'destroy'])->middleware('auth')->name('logout');

/* ------------------------------------------------------------------ Paiement (passerelle) */
Route::post('/paiement/notification/{passerelle}', [PaiementWebhookController::class, 'notification'])->name('paiement.notification');
Route::get('/paiement/retour/{reference}', [PaiementWebhookController::class, 'retour'])->middleware('auth')->name('paiement.retour');

/* ------------------------------------------------------------------ Notifications (parents et équipe) */
Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/flux', [NotificationController::class, 'flux'])->name('flux');
    Route::post('/lues', [NotificationController::class, 'toutLire'])->name('lues');
    Route::get('/{id}', [NotificationController::class, 'ouvrir'])->name('ouvrir');
});

/* ------------------------------------------------------------------ Espace parent */
Route::middleware(['auth', 'parent'])->prefix('espace')->name('espace.')->group(function () {
    Route::get('/', [Famille\EspaceController::class, 'dashboard'])->name('dashboard');
    Route::get('/plans', [Famille\EspaceController::class, 'plans'])->name('plans');

    Route::get('/enfants', [Famille\EnfantController::class, 'index'])->name('enfants');
    Route::post('/enfants', [Famille\EnfantController::class, 'store'])->name('enfants.store');
    Route::put('/enfants/{enfant}', [Famille\EnfantController::class, 'update'])->name('enfants.update');

    Route::get('/paiements', [Famille\PaiementController::class, 'index'])->name('paiements');
    Route::post('/paiements', [Famille\PaiementController::class, 'store'])->middleware('throttle:paiement')->name('paiements.store');
    Route::get('/paiements/{paiement:reference}/statut', [Famille\PaiementController::class, 'statut'])->name('paiements.statut');
    Route::get('/recus/{paiement:recu_numero}', [Famille\PaiementController::class, 'recu'])->name('recus.show');
    Route::get('/recus/{paiement:recu_numero}/pdf', [Famille\PaiementController::class, 'pdf'])->name('recus.pdf');

    Route::get('/demandes', [Famille\DemandeController::class, 'index'])->name('demandes');
    Route::get('/demandes/{demande:reference}', [Famille\DemandeController::class, 'show'])->name('demandes.show');
    Route::post('/demandes/{demande:reference}/documents', [Famille\DemandeController::class, 'completer'])->name('demandes.completer');

    Route::get('/documents', [Famille\DocumentController::class, 'index'])->name('documents');
    Route::post('/documents', [Famille\DocumentController::class, 'store'])->name('documents.store');
    Route::get('/documents/{document}', [Famille\DocumentController::class, 'show'])->name('documents.show');

    Route::get('/profil', [Famille\ProfilController::class, 'edit'])->name('profil');
    Route::put('/profil', [Famille\ProfilController::class, 'update'])->name('profil.update');
    Route::put('/profil/mot-de-passe', [Famille\ProfilController::class, 'motDePasse'])->name('profil.password');
    Route::put('/profil/pin', [Famille\ProfilController::class, 'pin'])->name('profil.pin');
    Route::put('/profil/notifications', [Famille\ProfilController::class, 'notifications'])->name('profil.notifications');
});

/* ------------------------------------------------------------------ Back-office */
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('/connexion', [AdminConnexionController::class, 'create'])->name('login');
        Route::post('/connexion', [AdminConnexionController::class, 'store'])->middleware('throttle:connexion');
        Route::get('/verification', [AdminConnexionController::class, 'code'])->name('2fa');
        Route::post('/verification', [AdminConnexionController::class, 'verifier'])->middleware('throttle:connexion')->name('2fa.verifier');
        Route::post('/verification/renvoyer', [AdminConnexionController::class, 'renvoyer'])->middleware('throttle:otp')->name('2fa.renvoyer');
    });

    Route::middleware(['auth', 'staff'])->group(function () {
        Route::post('/deconnexion', [AdminConnexionController::class, 'destroy'])->name('logout');
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('permission:demandes.voir')->group(function () {
            Route::get('/demandes', [Admin\DemandeController::class, 'index'])->name('demandes.index');
            Route::get('/demandes/{demande:reference}', [Admin\DemandeController::class, 'show'])->name('demandes.show');
            Route::put('/demandes/{demande:reference}/note', [Admin\DemandeController::class, 'note'])->name('demandes.note');
            Route::get('/documents/{document}', [Admin\DocumentController::class, 'show'])->name('documents.show');
        });
        Route::middleware('permission:demandes.decider')->group(function () {
            Route::post('/demandes/{demande:reference}/valider', [Admin\DemandeController::class, 'valider'])->name('demandes.valider');
            Route::post('/demandes/{demande:reference}/refuser', [Admin\DemandeController::class, 'refuser'])->name('demandes.refuser');
            Route::post('/demandes/{demande:reference}/piece', [Admin\DemandeController::class, 'piece'])->name('demandes.piece');
            Route::put('/documents/{document}/statut', [Admin\DocumentController::class, 'statut'])->name('documents.statut');
        });

        Route::middleware('permission:familles.voir')->group(function () {
            Route::get('/familles', [Admin\FamilleController::class, 'index'])->name('familles.index');
            Route::get('/familles/{user}', [Admin\FamilleController::class, 'show'])->name('familles.show');
        });

        Route::middleware('permission:paiements.voir')->group(function () {
            Route::get('/paiements', [Admin\PaiementController::class, 'index'])->name('paiements.index');
            Route::post('/paiements/{paiement}/verifier', [Admin\PaiementController::class, 'verifier'])->name('paiements.verifier');
            Route::get('/paiements/{paiement}/recu', [Admin\PaiementController::class, 'recu'])->name('paiements.recu');
        });
        Route::middleware('permission:paiements.gerer')->group(function () {
            Route::post('/echeances/{echeance}/paiement', [Admin\PaiementController::class, 'manuel'])->name('paiements.manuel');
            Route::post('/paiements/{paiement}/confirmer', [Admin\PaiementController::class, 'confirmer'])->name('paiements.confirmer');
            Route::post('/paiements/{paiement}/rejeter', [Admin\PaiementController::class, 'rejeter'])->name('paiements.rejeter');
        });

        Route::get('/retards', [Admin\RetardController::class, 'index'])->middleware('permission:familles.voir')->name('retards.index');
        Route::middleware('permission:relances.envoyer')->group(function () {
            Route::post('/retards/relancer-tous', [Admin\RetardController::class, 'relancerTous'])->name('retards.relancer-tous');
            Route::post('/retards/{echeance}/relancer', [Admin\RetardController::class, 'relancer'])->name('retards.relancer');
            Route::post('/retards/{echeance}/appel', [Admin\RetardController::class, 'appel'])->name('retards.appel');
        });

        Route::get('/etablissements', [Admin\EtablissementController::class, 'index'])->name('etablissements.index');
        Route::middleware('permission:etablissements.gerer')->group(function () {
            Route::post('/etablissements', [Admin\EtablissementController::class, 'store'])->name('etablissements.store');
            Route::put('/etablissements/{etablissement}', [Admin\EtablissementController::class, 'update'])->name('etablissements.update');
            Route::delete('/etablissements/{etablissement}', [Admin\EtablissementController::class, 'destroy'])->name('etablissements.destroy');
        });

        Route::middleware('permission:messages.voir')->group(function () {
            Route::get('/messages', [Admin\MessageController::class, 'index'])->name('messages.index');
            Route::put('/messages/{message}', [Admin\MessageController::class, 'traiter'])->name('messages.traiter');
        });

        Route::middleware('permission:equipe.gerer')->group(function () {
            Route::get('/equipe', [Admin\EquipeController::class, 'index'])->name('equipe.index');
            Route::post('/equipe', [Admin\EquipeController::class, 'store'])->name('equipe.store');
            Route::put('/equipe/{user}', [Admin\EquipeController::class, 'update'])->name('equipe.update');
        });

        Route::middleware('permission:parametres.gerer')->group(function () {
            Route::get('/parametres', [Admin\ParametreController::class, 'edit'])->name('parametres.edit');
            Route::put('/parametres', [Admin\ParametreController::class, 'update'])->name('parametres.update');
        });

        Route::get('/journal', [Admin\JournalController::class, 'index'])->name('journal.index');
    });
});
