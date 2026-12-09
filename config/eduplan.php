<?php

return [

    'nom' => 'EDUPLAN',
    'slogan' => 'Payer l’école étape par étape',
    'description' => 'EDUPLAN permet aux familles du Burkina Faso de payer la scolarité de leurs enfants étape par étape, selon un échéancier clair, par mobile money.',

    'contact' => [
        'email' => env('EDUPLAN_CONTACT_EMAIL', 'contact@educplan.net'),
        'telephone' => env('EDUPLAN_CONTACT_TEL', '+226 06 63 48 48'),
        'whatsapp' => env('EDUPLAN_WHATSAPP', '+226 06 63 48 48'),
        'adresse' => '227, avenue Yatenga, Centre, Ouagadougou, Burkina Faso',
        'rue' => '227, avenue Yatenga',
        'ville' => 'Ouagadougou',
        'region' => 'Centre',
        'pays' => 'BF',
        'horaires' => 'Lun. – ven., 8 h – 18 h',
        'alertes' => env('EDUPLAN_ALERT_EMAIL', env('EDUPLAN_CONTACT_EMAIL', 'contact@educplan.net')),
    ],

    // Réseaux sociaux : seuls les liens renseignés s'affichent sur le site
    'reseaux' => [
        'facebook' => env('EDUPLAN_FACEBOOK', 'https://www.facebook.com/educplan'),
        'linkedin' => env('EDUPLAN_LINKEDIN', 'https://www.linkedin.com/company/147089494/'),
        'instagram' => env('EDUPLAN_INSTAGRAM'),
        'whatsapp' => 'https://wa.me/22606634848',
    ],

    'seed_password' => env('EDUPLAN_SEED_PASSWORD', 'Eduplan@2026'),

    /* Rôles de l'équipe et droits (matrice du back-office) */
    'roles' => [
        'admin' => ['libelle' => 'Administrateur·rice', 'court' => 'Admin'],
        'analyste' => ['libelle' => 'Analyste crédit', 'court' => 'Analyste'],
        'conseiller' => ['libelle' => 'Conseiller·ère familles', 'court' => 'Conseiller'],
        'recouvrement' => ['libelle' => 'Recouvrement', 'court' => 'Recouvrement'],
        'lecture' => ['libelle' => 'Lecture seule (finance)', 'court' => 'Lecture'],
    ],

    'permissions' => [
        'demandes.voir' => ['libelle' => 'Voir les demandes', 'roles' => ['admin', 'analyste', 'conseiller', 'recouvrement', 'lecture']],
        'demandes.decider' => ['libelle' => 'Valider / refuser', 'roles' => ['admin', 'analyste']],
        'familles.voir' => ['libelle' => 'Voir les familles', 'roles' => ['admin', 'analyste', 'conseiller', 'recouvrement', 'lecture']],
        'relances.envoyer' => ['libelle' => 'Relancer', 'roles' => ['admin', 'conseiller', 'recouvrement']],
        'paiements.voir' => ['libelle' => 'Voir les paiements', 'roles' => ['admin', 'analyste', 'recouvrement', 'lecture']],
        'paiements.gerer' => ['libelle' => 'Enregistrer un paiement', 'roles' => ['admin', 'recouvrement']],
        'etablissements.gerer' => ['libelle' => 'Gérer les établissements', 'roles' => ['admin', 'conseiller']],
        'messages.voir' => ['libelle' => 'Messages de contact', 'roles' => ['admin', 'conseiller']],
        'equipe.gerer' => ['libelle' => 'Équipe & rôles', 'roles' => ['admin']],
        'parametres.gerer' => ['libelle' => 'Paramètres', 'roles' => ['admin']],
    ],

    'classes' => ['Maternelle (PS/MS/GS)', 'CP1', 'CP2', 'CE1', 'CE2', 'CM1', 'CM2', '6e', '5e', '4e', '3e', '2nde', '1re', 'Terminale', 'Supérieur (BTS, Licence…)'],

    'communes' => ['Ouagadougou', 'Bobo-Dioulasso', 'Koudougou', 'Ouahigouya', 'Banfora', 'Kaya', 'Tenkodogo', 'Fada N’Gourma', 'Dédougou', 'Ziniaré', 'Koupéla', 'Pouytenga', 'Manga', 'Réo', 'Gaoua', 'Dori', 'Kombissiri', 'Saaba', 'Komsilga', 'Autre ville'],

    'pieces' => ['CNIB (carte nationale d’identité burkinabè)', 'Passeport', 'Carte consulaire', 'Carte de résident', 'Attestation d’identité'],

    'nationalites' => ['Burkinabè', 'Ivoirienne', 'Malienne', 'Nigérienne', 'Togolaise', 'Ghanéenne', 'Béninoise', 'Autre'],

    'revenus' => ['Moins de 150 000 F CFA', '150 000 – 300 000 F CFA', '300 000 – 600 000 F CFA', 'Plus de 600 000 F CFA', 'Je préfère ne pas répondre'],

    'liens' => ['Père', 'Mère', 'Tuteur / tutrice légal(e)'],

    'niveaux' => ['Primaire', 'Secondaire', 'Supérieur'],

    'frequences' => [1 => 'Mensuelle', 2 => 'Tous les 2 mois', 3 => 'Trimestrielle'],

    /*
     * Moyens de paiement. « numero » = numéro marchand vers lequel le parent envoie l'argent
     * (paiement par transfert, vérifié par l'équipe avant l'émission du reçu).
     */
    'moyens' => [
        'orange_money' => ['libelle' => 'Orange Money', 'abr' => 'OM', 'couleur' => '#F27A1A', 'mobile' => true,
            'numero' => env('EDUPLAN_ORANGE_MONEY', '+226 06 63 48 48')],
        'moov_money' => ['libelle' => 'Moov Money', 'abr' => 'Moov', 'couleur' => '#0066B3', 'mobile' => true,
            'numero' => env('EDUPLAN_MOOV_MONEY', '+226 60 43 69 69')],
        'virement' => ['libelle' => 'Virement / espèces', 'abr' => 'VIR', 'couleur' => '#6B7385', 'mobile' => false, 'guichet' => true],
    ],

    /* Pièces justificatives d'une demande */
    'documents_demande' => [
        'identite' => ['libelle' => 'Pièce d’identité du parent', 'requis' => true],
        'inscription' => ['libelle' => 'Certificat d’inscription / facture', 'requis' => true],
        'revenus' => ['libelle' => 'Justificatif de revenus', 'requis' => true],
        'domicile' => ['libelle' => 'Justificatif de domicile', 'requis' => false],
    ],

    'documents_types' => [
        'identite' => 'Pièce d’identité',
        'inscription' => 'Certificat d’inscription',
        'revenus' => 'Justificatif de revenus',
        'domicile' => 'Justificatif de domicile',
        'naissance' => 'Extrait d’acte de naissance',
        'photo' => 'Photo d’identité',
        'autre' => 'Autre document',
    ],

    'upload_max_ko' => 5120,

    /* Valeurs par défaut des paramètres (modifiables dans le back-office) */
    'parametres' => [
        'versements_min' => 2,
        'versements_max' => 10,
        'frais_service_pct' => 0,
        'montant_min' => 50000,
        'validation_auto_partenaires' => false,
        'rappel_jours_avant' => 3,
        'relance_jours_apres' => 1,
        'appel_jours_apres' => 5,
        'canal_sms' => true,
        'canal_whatsapp' => true,
        'canal_email' => true,
        'modele_rappel' => 'Bonjour {prenom}, votre échéance EDUPLAN de {montant} pour {enfant} est prévue le {date}. Payez depuis votre espace : {lien}',
        'moyens_actifs' => ['orange_money', 'moov_money', 'virement'],
    ],
];
