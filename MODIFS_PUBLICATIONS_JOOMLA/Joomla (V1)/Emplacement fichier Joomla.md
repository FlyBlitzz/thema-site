# Emplacement des fichiers Joomla

Ce document indique où placer les fichiers dans l’arborescence Joomla pour la page **Publications HAL** (module Joomla + API + assets module).

## 1) API (accès PostgreSQL + JSON)

À placer dans :

- `site/api/database.php`
- `site/api/publications.php`

> `database.php` retourne un tableau PHP de config PostgreSQL (`host`, `dbname`, `user`, `password`, etc.).  
> `publications.php` renvoie le JSON des publications filtrées par année (`annee`) et langue (`lang`).

---

## 2) Module Joomla : `mod_thema_publications`

### Code du module (PHP + layout)
À placer dans :

- `site/modules/mod_thema_publications/mod_thema_publications.php`
- `site/modules/mod_thema_publications/mod_thema_publications.xml`
- `site/modules/mod_thema_publications/tmpl/default.php`

### Assets du module (JS + CSS)
À placer dans :

- `site/media/mod_thema_publications/js/publications.js`
- `site/media/mod_thema_publications/css/publications.css`

> Le module charge directement ses propres assets depuis `/media/mod_thema_publications/...`

---

## 3) Installation via ZIP (recommandé)

1. Récupérer le fichier ZIP installable du module.
2. Dans l’administration Joomla : **Système → Installation/Extension → Archive à envoyer**
3. Sélectionner le ZIP puis lancer l’installation.

Après installation, Joomla place automatiquement les fichiers aux bons emplacements (`/modules/...` et `/media/...`).