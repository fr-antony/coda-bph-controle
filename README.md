# Contrôle PHP B1 — le jeu des allumettes

Dépôt de départ du contrôle surveillé du module **PHP backend (B1)** de Coda. Le sujet complet est
sur le site du module : <https://school.adriengras.fr/docs/coda/b1/php/evaluation/controle>.

## Démarrer

1. Arrêtez les conteneurs de l'atelier en cours (Lowify, par exemple) : `docker compose down` dans
   son dossier. Les deux projets utilisent les mêmes ports.
2. Forkez ce dépôt sur votre compte GitHub, clonez votre fork, puis lancez la stack à la racine :

   ```bash
   docker compose up -d --build
   ```

3. Ouvrez <https://localhost> dans votre navigateur (le certificat est auto-signé : acceptez
   l'avertissement). Une page vide intitulée « Le jeu des allumettes » doit s'afficher.

Tout votre travail se fait dans `app/index.php`. La classe `HTMLPage` du cours est fournie dans
`app/inc/page.inc.php`.

## Le contrat

La correction joue votre jeu avec un script. Il ne fonctionne que si vous respectez ces cinq points :

1. Tout le jeu vit dans `app/index.php` (vous pouvez y inclure d'autres fichiers).
2. Le coup se joue avec un formulaire en `POST` vers `index.php`.
3. Le nombre d'allumettes retirées par le joueur arrive dans le champ `take`.
4. Le nombre d'allumettes restantes **avant** le coup arrive dans le champ caché `remaining`.
5. Le lien « Rejouer » mène à `index.php` sans données POST.

## Heure limite

Poussez votre travail avant **10 h 40**. Un commit poussé après cette heure n'est pas pris en compte.
