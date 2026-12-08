<?php

return [

    'nom' => 'EDUPLAN',
    'slogan' => 'Payer l’école étape par étape',
    'description' => 'EDUPLAN permet aux familles de Côte d’Ivoire de payer la scolarité de leurs enfants étape par étape, selon un échéancier clair, par mobile money.',

    'contact' => [
        'email' => env('EDUPLAN_CONTACT_EMAIL', 'contact@eduplan.com'),
        'telephone' => env('EDUPLAN_CONTACT_TEL', '+225 07 00 00 00 00'),
        'whatsapp' => env('EDUPLAN_WHATSAPP', '+225 07 00 00 00 00'),
        'adresse' => 'Abidjan, Côte d’Ivoire',
        'horaires' => 'Lun. – ven., 8 h – 18 h',
        'alertes' => env('EDUPLAN_ALERT_EMAIL', env('EDUPLAN_CONTACT_EMAIL', 'contact@eduplan.com')),
    ],

    'reseaux' => [
        'facebook' => 'https://www.facebook.com/',
        'instagram' => 'https://www.instagram.com/',
        'linkedin' => 'https://www.linkedin.com/',
        'whatsapp' => 'https://wa.me/2250700000000',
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

    'communes' => ['Abobo', 'Adjamé', 'Attécoubé', 'Cocody', 'Koumassi', 'Marcory', 'Plateau', 'Port-Bouët', 'Treichville', 'Yopougon', 'Bingerville', 'Songon', 'Anyama', 'Autre ville'],

    'pieces' => ['Carte nationale d’identité', 'Passeport', 'Carte consulaire', 'Titre de séjour', 'Attestation d’identité'],

    'nationalites' => ['Ivoirienne', 'Burkinabè', 'Malienne', 'Guinéenne', 'Sénégalaise', 'Autre'],

    'revenus' => ['Moins de 150 000 F CFA', '150 000 – 300 000 F CFA', '300 000 – 600 000 F CFA', 'Plus de 600 000 F CFA', 'Je préfère ne pas répondre'],

    'liens' => ['Père', 'Mère', 'Tuteur / tutrice légal(e)'],

    'niveaux' => ['Primaire', 'Secondaire', 'Supérieur'],

    'frequences' => [1 => 'Mensuelle', 2 => 'Tous les 2 mois', 3 => 'Trimestrielle'],

    /* Moyens de paiement : code => [libellé, abréviation, couleur, canal CinetPay] */
    'moyens' => [
        'orange_money' => ['libelle' => 'Orange Money', 'abr' => 'OM', 'couleur' => '#F27A1A', 'mobile' => true],
        'mtn_momo' => ['libelle' => 'MTN MoMo', 'abr' => 'MoMo', 'couleur' => '#E5B800', 'mobile' => true],
        'moov_money' => ['libelle' => 'Moov Money', 'abr' => 'Moov', 'couleur' => '#0066B3', 'mobile' => true],
        'wave' => ['libelle' => 'Wave', 'abr' => 'W', 'couleur' => '#1DC8F2', 'mobile' => true],
        'carte' => ['libelle' => 'Carte bancaire', 'abr' => 'CB', 'couleur' => '#0B2E6B', 'mobile' => false],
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
        'moyens_actifs' => ['orange_money', 'mtn_momo', 'moov_money', 'wave', 'carte', 'virement'],
    ],
];
