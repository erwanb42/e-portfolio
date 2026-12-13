# E-portfolio - BOYER Erwan

Site web de présentation personnelle réalisé avec **Symfony** pour la **SAE 1.04 « Se présenter sur Internet »**.
BUT Réseaux et Télécommunications, 1re année - IUT de Roanne - Groupe TP B1.

## Pages du site

| Page | Adresse | Contenu |
|---|---|---|
| Accueil (anglais) | `/` | Présentation et container « Learn more » |
| Loisirs (anglais) | `/hobbies` | Mes loisirs avec photos libres de droits |
| CV (français) | `/cv` | Formations, expériences, compétences |
| Téléchargement du CV | `/cv/telecharger` | Formulaire sans base de données, puis téléchargement du PDF |
| E-portfolio | `/portfolio` | Mes 3 compétences avec preuves et analyse réflexive |

## Technologies

- Symfony 7 (PHP 8.3), templates Twig
- Bootstrap 5 avec le thème Bootswatch Zephyr
- Git et GitHub

## Architecture

![Architecture du site](docs/architecture.png)

![Plan du site](docs/plan_du_site.png)

- `src/Controller/` : les contrôleurs (Home, Hobbies, Cv, Portfolio) et leurs routes
- `templates/` : les pages Twig, avec `base.html.twig` commun (navbar et footer)
- `public/` : les images et le PDF du CV

## Lancer le projet

```
git clone https://github.com/erwanb42/e-portfolio.git
cd e-portfolio
composer install
php bin/console importmap:install
symfony server:start -d
```

Puis ouvrir http://127.0.0.1:8000

## Usage de l'IA

J'ai utilisé l'IA tout au long de ce projet, comme un assistant :
- pour me proposer du code (contrôleurs, templates), que j'ai ensuite intégré, testé et adapté ;
- pour m'expliquer chaque partie du code ;
- pour m'aider à comprendre et corriger les erreurs.

De mon côté :
- j'ai fourni tout le contenu (mes informations, mes photos, mes preuves, mon ressenti) ;
- j'ai fait les choix (pages, thème, contenu du portfolio, mes auto-évaluations) ;
- j'ai vérifié ce que proposait l'IA et je l'ai corrigée quand elle se trompait ;
- j'ai testé le site, repéré les erreurs et vérifié chaque résultat.

## Auteur

BOYER Erwan - © 2026 - Tous droits réservés.
