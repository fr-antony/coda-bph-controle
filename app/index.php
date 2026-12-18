<?php

require_once 'inc/page.inc.php';

const ALLUMETTES = 21;

function affichageAllumette(): string {
    $affichage = '';
    for ($i = 1; $i <= ALLUMETTES; $i++) {
        $affichage .= " | A-$i | ";
    }
    return $affichage;
}

$affichageAllumette = affichageAllumette();

$page = <<<HTML
<div>
    $affichageAllumette
</div>
HTML;

echo (new HTMLPage("Le jeu des allumettes"))
    ->addContent($page)
    ->render();