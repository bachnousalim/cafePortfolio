# Guide de Déploiement sur Render

## Configuration

Ce projet est configuré pour être déployé sur Render avec les paramètres suivants :

### Variables d'environnement configurées dans render.yaml :

- `APP_ENV=production`
- `APP_DEBUG=false`
- `APP_KEY` (généré automatiquement)
- `APP_URL=https://cafe-portfolio.onrender.com`
- `DB_CONNECTION=sqlite`
- `DB_DATABASE=/opt/render/project/src/database/database.sqlite`
- `CACHE_DRIVER=file`
- `SESSION_DRIVER=file`
- `QUEUE_DRIVER=sync`
- `LOG_CHANNEL=stack`

## Processus de déploiement

1. Le Dockerfile installe PHP 8.2 avec Apache
2. Installation des dépendances Composer et npm
3. Build des assets avec Vite
4. Exécution du script `deploy.sh` qui :
   - Crée la base de données SQLite
   - Exécute les migrations
   - Optimise l'application (cache config, routes, views)
   - Démarre Apache

## Résolution des problèmes

Si vous rencontrez des erreurs :

1. Vérifiez que tous les fichiers sont bien commités
2. Assurez-vous que la base de données SQLite peut être créée
3. Vérifiez les logs de déploiement sur Render

## Structure des fichiers

- `render.yaml` : Configuration Render
- `Dockerfile` : Configuration Docker
- `deploy.sh` : Script de déploiement
- `package.json` : Dépendances npm
- `composer.json` : Dépendances PHP 