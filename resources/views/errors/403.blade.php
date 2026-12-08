@include('errors.cadre', ['code' => 403, 'titre' => 'Accès refusé', 'texte' => $exception->getMessage() ?: 'Vous n’avez pas les droits pour afficher cette page.'])
