# Guide de Déploiement sur Render

## Configuration

Ce projet est configuré pour être déployé sur Render avec PostgreSQL comme base de données.

### Variables d'environnement configurées dans render.yaml :

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY` (généré automatiquement)
- `APP_URL=https://cafe-portfolio.onrender.com`
- `DB_CONNECTION=pgsql`
- `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` (configurés automatiquement depuis la base de données Render)
- `CACHE_DRIVER=file`
- `SESSION_DRIVER=file`
- `QUEUE_DRIVER=sync`
- `LOG_CHANNEL=stack`

## Base de données PostgreSQL

Le projet utilise une base de données PostgreSQL hébergée sur Render :
- **Nom** : cafe-portfolio-db
- **Plan** : free
- **Région** : frankfurt

## Processus de déploiement

1. Le Dockerfile installe PHP 8.2 avec Apache et les extensions PostgreSQL
2. Installation des dépendances Composer et npm
3. Build des assets avec Vite
4. Exécution du script `deploy.sh` qui :
   - Exécute les migrations PostgreSQL
   - Exécute les seeders pour peupler la base de données
   - Optimise l'application (cache config, routes, views)
   - Démarre Apache

## Résolution des problèmes

Si vous rencontrez des erreurs :

1. Vérifiez que tous les fichiers sont bien commités
2. Assurez-vous que la base de données PostgreSQL est bien créée sur Render
3. Vérifiez les logs de déploiement sur Render
4. Vérifiez la connexion à la base de données dans les variables d'environnement

## Structure des fichiers

- `render.yaml` : Configuration Render avec base de données PostgreSQL
- `Dockerfile` : Configuration Docker avec extensions PostgreSQL
- `deploy.sh` : Script de déploiement
- `package.json` : Dépendances npm
- `composer.json` : Dépendances PHP 