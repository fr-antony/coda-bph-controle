<?php

require_once 'inc/page.inc.php';

const ALLUMETTES = 21;

$prise = 0;

function priseAllumette(int $take): string {
    $take += 1;

    return $take;
}

function affichageAllumette(int $reste): string {
    $affichage = '';
    for ($i = 1; $i <= ALLUMETTES; $i++) {
        $affichage .= " | A-$i | ";
    }
    return $affichage;
}

$priseAllumette = priseAllumette(htmlspecialchars($_POST["take"]));
$affichageAllumette = affichageAllumette(ALLUMETTES - $priseAllumette);

$page = <<<HTML
<h1>Le jeu des Allumettes</h1>
$affichageAllumette

<form method="POST">
    <input type="hidden" name="remaining" value="$affichageAllumette">
    <input type="submit" name="take" value="1">
    <input type="submit" name="take" value="2">
    <input type="submit" name="take" value="3">
</form>
HTML;

echo (new HTMLPage("Le jeu des allumettes"))
    ->addContent($page)
    ->render();