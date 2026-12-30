<?php

require_once __DIR__ . '/inc/page.inc.php';

$content = <<<HTML
<main class="container py-5">
    <h1>Hello PHP</h1>
    <p>Le squelette fonctionne. À vous de jouer : remplacez cette page par l'accueil de votre projet.</p>
</main>
HTML;

echo (new HTMLPage('Mon projet'))
    ->setupBootstrap()
    ->addContent($content)
    ->render();
