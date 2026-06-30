# CEB Tactical Operations

## General

Quiz interactif Symfony pour préparer Nolhan au CEB (Belgique). Application locale uniquement.

## Stack

- Symfony 8.1, PHP 8.4, MySQL 8.4 (Docker, port 6033)
- Tailwind CSS v4 (`symfonycasts/tailwind-bundle`) — config CSS-first via `@theme` dans `assets/styles/app.css`, pas de `tailwind.config.js`
- GSAP 3.14 + SortableJS 1.15 via Import Map (pas de CDN)
- Stimulus 3.2.2, Turbo 7.3.0, Symfony UX Live Components
- Doctrine ORM 3.6, Asset Mapper

## Commandes

```bash
make run              # Docker + Symfony server
make tailwind         # Tailwind watch mode
make abort            # Stop tout
make test             # PHPUnit (tests unitaires, sans DB)
make stan             # PHPStan level 7
php bin/console app:init-game          # Seed player + 14 badges (idempotent)
php bin/console app:init-game --reset  # Remet tout à zéro
```

## Architecture

- **Entités** : `Player`, `QuizSession`, `SessionAnswer`, `Badge` (4 entités, 4 repositories)
- **DTOs** : `Question`, `Choice`, `GridRow`, `QuizSessionData`, `QuizAnswerData` (dans `src/DTO/`)
- **Services** : `QuestionLoader`, `SessionManager`, `GamificationService`, `BadgeChecker`, `EasterEggService`
- **Questions** : fichiers YAML dans `data/questions/` (3 fichiers, 334 questions : maths 132, sciences 120, éveil 82)
- **Types de questions** : `qcm_single`, `qcm_multiple`, `true_false`, `grid`, `ordering`
- **Live Component** : `QuizPlay` gère tout le flux de quiz (pas de FormFlow)
- **Images portfolio** : extraites des PDFs dans `public/images/portfolio/{year}/`

## Tests

- **PHPUnit 13** — tests unitaires purs dans `tests/` (pas de base de données, ~0,5 s)
- `tests/Service/` : `GamificationServiceTest` (XP/niveaux), `EasterEggServiceTest`, `QuestionLoaderTest` (charge les vrais YAML + vérifie unicité des IDs et validité des types), `SessionManagerTest` (moteur de correction des 5 types via stubs EM/repos)
- `tests/DTO/` : `QuestionTest`, `QuizSessionDataTest`
- PHPUnit 13 : utiliser `createStub()` (pas `createMock()`) pour les doubles sans vérification d'appels, sinon notice « No expectations configured »
- `phpunit.dist.xml` a `failOnDeprecation`/`failOnNotice`/`failOnWarning` à `true` — toute notice fait échouer la suite
- Non couvert (nécessite une DB de test via `WebTestCase`) : `BadgeChecker`, repositories Doctrine, controllers

## Conventions

- Joueur unique (Nolhan) — pas de système d'authentification
- Sessions de 20 questions aléatoires par matière
- Quiz multi-step géré via état en session HTTP (pas de bundle FormFlow)
- Préférer CSS pur quand possible (`:has(:checked)` pour les sélections, `@keyframes` pour les animations)
- Préférer Symfony UX Live Components plutôt que des controllers Stimulus
- Easter eggs : références Call of Duty Black Ops 7 et Roblox

## Gamification

- XP : +10 correct, +20 streak 5, +50 streak 10, +30 session, +100 perfect
- 8 niveaux (0→3000 XP) : Recrue → Soldat → Caporal → Sergent → Lieutenant → Capitaine → Commandant → Général
- 15 badges (progression, performance, streak, matière)
- Scorestreaks Black Ops 7 : Scout Pulse (3), RC-XD (5), D.A.W.G. (7), Hellstorm (10), VTOL Warship (15), EMP Systems (20)

## Fichiers clés

| Fichier | Rôle |
|---------|------|
| `src/Twig/Components/QuizPlay.php` | Live Component principal du quiz |
| `src/Service/SessionManager.php` | Logique de session quiz + vérification réponses |
| `src/Service/GamificationService.php` | XP, niveaux, streaks |
| `src/Service/QuestionLoader.php` | Chargement YAML → DTOs |
| `data/questions/*.yaml` | Banque de questions |
| `assets/styles/app.css` | Thème Tailwind v4 + animations CSS |
| `templates/components/QuizPlay.html.twig` | Template du Live Component |

## Design System

- **Esthétique** : HUD tactique/militaire inspiré Call of Duty (pas un dashboard SaaS générique)
- **Polices** : Chakra Petch (headings), Exo 2 (body), Share Tech Mono (mono) — via Google Fonts
- **Couleurs clés** : cyan `#00d4ff`, cyber green `#00ff88`, gold `#ffaa00` sur fond dark `#060810`
- **Classes CSS custom** : `.tac-card`, `.tac-corners`, `.tac-corners-gold`, `.tac-btn`, `.tac-btn-gold`, `.tac-btn-filled`, `.power-gauge`, `.mission-card`, `.quiz-choice`, `.achievement-unlocked`, `.achievement-locked`
- **Scan lines** : overlay via `<div class="scan-lines">` dans `base.html.twig` (pas `body::after` qui casse le scroll)

## Gotchas

- Tailwind v4 détecté automatiquement par le bundle — utilise `@import "tailwindcss"` + `@theme {}`, PAS les anciennes directives `@tailwind`
- SortableJS : les options `chosenClass`/`ghostClass`/`dragClass` n'acceptent qu'**une seule** classe CSS (pas d'espaces)
- Live Components + Stimulus : le modal doit être wrappé hors du Live Component avec `data-live-ignore`
- `data-model="on(change)|norender|propName"` pour les champs hidden gérés par Stimulus
- Les questions ordering sont mélangées aléatoirement à l'affichage initial
- QCM single : les `<input type="radio">` doivent avoir un attribut `name` commun, sinon le navigateur les traite comme indépendants (bug exploit)
- Ne PAS utiliser `body::after` avec `position: fixed` pour les overlays visuels — cela casse le scroll du body dans certains contextes
