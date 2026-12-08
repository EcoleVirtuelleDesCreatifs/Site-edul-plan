@php
    $flash = [];
    foreach (['succes' => 'success', 'erreur' => 'danger', 'info' => 'info'] as $cle => $type) {
        if (session($cle)) { $flash[] = [$type, session($cle)]; }
    }
    if (isset($errors) && $errors->any() && ! ($masquerErreurs ?? false)) { $flash[] = ['danger', $errors->first()]; }
@endphp
data-flash='@json($flash, JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG)'
