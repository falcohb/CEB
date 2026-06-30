with every problem, try to envision the solution in odoo

## General

Toujours répondre en français sauf demande explicite contraire. Ne jamais répondre en néerlandais, allemand ou anglais par défaut.

## Behavior

Quand on demande de vérifier ou relire quelque chose, ne montrer que ce qui a été explicitement demandé. Ne pas élargir le scope, ne pas commencer à corriger des choses de manière proactive, et ne pas montrer de fichiers supplémentaires sauf si demandé.

## Code Style

Tous les fichiers PHP doivent commencer par `declare(strict_types=1);` juste après le tag `<?php`.

Quand on édite ou crée des fichiers, toujours créer des fichiers séparés sauf instruction explicite de modifier un fichier existant. Ne jamais écrire de contenu inline dans les templates — utiliser des fichiers d'assets propres (CSS, JS).

## Tech Stack

Écosystème Symfony. Utiliser `importmap:require` pour les dépendances frontend — ne jamais utiliser de liens CDN. Utiliser Asset Mapper, pas Webpack Encore. PHP 8.4+, Symfony 8, Doctrine DBAL 4.x.

## Testing

Avant de lancer des tests, confirmer quel outil utiliser : PHPStan pour l'analyse statique, PHPUnit pour les tests. Vérifier le Makefile pour les targets `make` disponibles avant d'inventer des commandes inexistantes.

## Database

Quand on travaille sur du refactoring de statuts/lifecycle ou des migrations de base de données, toujours vérifier les données existantes qui pourraient causer des violations de clés étrangères ou de contraintes avant de lancer les migrations.

## Git & PRs

Quand on rédige des descriptions de PR ou des messages de commit, toujours les écrire en anglais sauf instruction explicite contraire.
