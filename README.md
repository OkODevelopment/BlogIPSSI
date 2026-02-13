# Blog IPSSI

Projet Symfony pour le blog IPSSI.

## Pr�requis
- PHP >= 8.4
- Composer
- Node.js (optionnel, si vous utilisez l�asset mapper/local dev)
- Docker / Docker Compose (optionnel)

## Installation
```bash
composer install
```

## Configuration
- Copier `.env` si besoin et ajuster les variables (DB, etc.).
- Pour un environnement dev local, vous pouvez d�finir `APP_ENV=dev`.

## Lancer le serveur (dev)
```bash
php -S localhost:8000 -t public
```

## Base de données (Doctrine)
```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

## Tests (si applicables)
```bash
php bin/phpunit
```
