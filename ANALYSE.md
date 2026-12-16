# ANALYSE DU PROJET DAYFLOW

## 1. Vue d'ensemble

DayFlow est une application PHP native de gestion de tâches quotidiennes, développée dans le cadre d'un mémoire universitaire. L'application est déployée sur XAMPP et utilise une base MySQL avec différents composants pour l'authentification, la gestion des tâches, l'historique, les notifications et l'administration.

### 1.1 Sources analysées

- `dayflow_db.sql` : fichier SQL complet créant la base de données `dayflow_db` avec toutes les tables et données de départ
- `Dayflow_final_v4.pdf` : document de mémoire décrivant le projet (extrait vers /tmp/dayflow_doc.txt)
- `dayflow/` : dossier complet de l'application PHP (code, SQL, assets, uploads)
- Fichiers de migration : `migration_01_utilisateur.sql` et `migration_02_admin.sql`
- Code PHP existant : pages utilisateur, pages administrateur, fichiers de traitement, configuration et notifications

### 1.2 Informations du projet

- **Nom du projet** : DayFlow
- **Type** : Application de gestion de tâches quotidiennes avec espace utilisateur et espace administrateur
- **Stack actuelle** : PHP natif + MySQL + Tailwind CSS (CDN)
- **Fuseau horaire** : Africa/Porto-Novo (UTC+1, Bénin)

---

## 2. Rôles et utilisateurs

### 2.1 Deux rôles définis

| Rôle | Description | Accès |
|------|-------------|-------|
| **utilisateur** | Utilisateur standard de l'application | Espace utilisateur (accueil, tâches, historique, profil) |
| **admin** | Administrateur de la plateforme | Espace administrateur (utilisateurs, alertes) |

### 2.2 Comptes de départ (données seed)

| Email | Rôle | Mot de passe | Statut |
|-------|------|--------------|--------|
| mouhassinali8@gmail.com | utilisateur | (haché) | actif |
| admin@gmail.com | admin | admin@password2026 | actif |
| ghost@gmail.com | utilisateur | (haché) | actif |

### 2.3 Règles de gestion des rôles

- Redirection de l'administrateur vers `admin/index.php` après connexion
- Redirection de l'utilisateur vers `user/index.php` après connexion
- Un administrateur ne peut pas supprimer son propre compte ni recevoir d'alertes
- Vérification du rôle en base à chaque requête dans l'espace administrateur (`garde.php`)
- Un utilisateur ne peut pas accéder à `admin/`, un administrateur est redirigé depuis l'espace utilisateur

---

## 3. Fonctionnalités existantes

### 3.1 Authentification

- **Connexion** (`connexion.php` + `php/traitement_connexion.php`)
  - Vérification email/mot de passe
  - Refus des comptes non actifs
  - Régénération de l'ID de session à la connexion (`session_regenerate_id(true)`)
  - Cookie "Se souvenir de moi" (30 jours)
  - Stockage du rôle dans la session

- **Inscription** (`inscription.php` + `php/traitement_inscription.php`)
  - Champs : nom, sexe, âge, photo, email, téléphone, mot de passe, confirmation
  - Validation serveur complète (email, âge 1-120, mot de passe ≥ 8 caractères, téléphone)
  - Photo de profil : vérification MIME réelle (PNG/JPG/WebP), 2 Mo max, nom aléatoire
  - Compte actif immédiatement (le paiement FedaPay n'est pas encore branché)
  - Redirection vers la connexion après création

- **Déconnexion** (`php/logout.php`)
  - Destruction complète de la session
  - Nouveau cookie de session pour le message de confirmation

- **Protection CSRF**
  - Jeton CSRF stocké en session, généré aléatoirement
  - Vérification lors de chaque action POST

### 3.2 Espace utilisateur

#### 3.2.1 Accueil (`user/index.php`)

- Salutation personnalisée avec prénom
- Affichage des tâches du jour
- 4 cartes statistiques :
  - Tâches terminées (sur le total du jour)
  - Tâches en cours
  - Tâches prévues
  - Productivité (pourcentage de tâches terminées)
- Liste des tâches du jour avec possibilité de :
  - Marquer comme terminée/non terminée
  - Démarrer une tâche (passer en "en cours")
  - Modifier
  - Supprimer avec confirmation
- Barre de recherche (Ctrl+K)
- Cloche de notifications
- Navigation mobile

#### 3.2.2 Tâches (`user/taches.php`)

- Liste complète des tâches regroupées par date
- Filtres : toutes, prévues, en cours, terminées
- Libellés de date contextuels (Aujourd'hui, Demain, Hier)
- Indication "En retard" pour les tâches non terminées et passées
- Recherche instantanée dans la barre
- Modale d'ajout/modification des tâches
- Possibilité d'ouvrir directement la modale via URL (`?ajouter=1` ou `?modifier=ID`)

#### 3.2.3 Historique (`user/historique.php`)

- Deux vues :
  - **Mes actions** : journal des actions (ajout, modification, statut, suppression)
  - **Tâches passées** : tâches dont la date est dépassée
- Filtres par type d'action
- Regroupement par jour
- Affichage des détails de chaque action

#### 3.2.4 Profil/Paramètres (`user/profil.php`)

- Modification du profil (nom, âge, téléphone)
- Email non modifiable (identifiant de connexion)
- Choix du mode de notification :
  - **Message** : notification dans l'application (cloche)
  - **E-mail** : e-mail envoyé en plus de la cloche
- Envoi de notification de test
- Changement de mot de passe (avec vérification du mot actuel)

### 3.3 Notifications et rappels

#### 3.3.1 Système de notifications

- **Cloche** : affichée dans la barre de navigation, icône avec badge du nombre de notifications non lues
- **API JSON** (`php/api_notifications.php`) :
  - GET : génère les rappels de l'utilisateur, renvoie ses notifications et le nombre de non-lues
  - POST avec `action=lire_toutes` : marque toutes les notifications comme lues
  - Polling toutes les 60 secondes (si la page est visible)
- **Table `notification`** : stocke les alertes et rappels avec canal, statut d'envoi, tentatives, lu/non lu

#### 3.3.2 Rappels automatiques

- Déclenchés 30 minutes avant l'heure d'une tâche (réglable via `DAYFLOW_RAPPEL_MINUTES`)
- Générés :
  1. À chaque actualisation de la cloche (pour l'utilisateur connecté)
  2. Par le script `php/rappels.php` (pour tous les utilisateurs, exécuté toutes les 5 minutes par planificateur)
- Condition : tâches non terminées, avec une heure définie, utilisateur actif
- Empêche les doublons via contrainte unique sur `(tache_id, type, echeance)`

#### 3.3.3 Envoi d'e-mails

- Fonction `envoyerEmail()` dans `php/notifications.php`
- Configuration via constantes : `DAYFLOW_MAIL_FROM`, `DAYFLOW_MAIL_NOM`
- Sous XAMPP : nécessite configuration de `php.ini` et `sendmail.ini` pour Gmail
- Statut "échoué" si l'envoi échoue, avec retry automatique

#### 3.3.4 Retry des échecs

- Fonction `retenterEchecs()` dans `php/notifications.php`
- Maximum 3 tentatives (`DAYFLOW_MAX_TENTATIVES`) dans les 24 dernières heures
- Relancable manuellement depuis l'interface admin

### 3.4 Espace administrateur

#### 3.4.1 Liste des utilisateurs (`admin/index.php`)

- Tableau de bord avec chiffres clés :
  - Total des utilisateurs
  - Comptes actifs
  - Notifiés par message
  - Notifiés par e-mail
- Recherche par nom ou e-mail
- Filtres par statut et mode de notification
- Liste des utilisateurs avec :
  - Photo de profil (ou initiales)
  - Nom, email, téléphone
  - Date d'inscription
  - Nombre de tâches
  - Statut (actif/inactif)
  - Mode de notification
  - Bouton de suppression (avec confirmation)
- Sélection multiple pour envoi d'alerte
- "Tout sélectionner"

#### 3.4.2 Ajout d'utilisateur (`admin/traitement_utilisateur.php`)

- Formulaire modal
- Champs : nom, sexe, âge, email, téléphone, mode de notification, mot de passe provisoire
- Validation serveur complète
- Vérification de l'unicité de l'email
- Compte actif immédiatement, sans paiement
- Mot de passe haché avec `password_hash()`

#### 3.4.3 suppression d'utilisateur

- Suppression en transaction :
  1. Notifications de l'utilisateur
  2. Historique de l'utilisateur
  3. Tâches de l'utilisateur
  4. Compte utilisateur
- Suppression de la photo de profil seulement si plus aucun compte ne l'utilise
- Impossible de supprimer un administrateur ou soi-même

#### 3.4.4 Alertes (`admin/traitement_alerte.php` + `admin/alertes.php`)

- **Envoi d'alerte** :
  - Destinataires : utilisateurs sélectionnés OU tous les utilisateurs affichés (selon filtre)
  - Chaque utilisateur reçoit l'alerte par SON mode (message ou e-mail)
  - Message textarea (max 500 caractères)
  - compteurs d'envoi et d'échecs affichés en retour
- **Suivi des alertes** (`alertes.php`) :
  - Liste des 100 dernières alertes
  - Statut d'envoi (envoyée, échec, en attente)
  - Canal (message/email)
  - Date d'envoi, lu/non lu, nombre de tentatives
  - Bouton de relance des échecs

#### 3.4.5 Garde administrateur (`admin/partials/garde.php`)

- Vérification en base que l'utilisateur connecté est bien un admin actif
- Protection contre l'accès direct non autorisé
- Fonction `verifierCsrf()` pour les traitements POST

---

## 4. Structure de la base de données

### 4.1 Tables définies

#### Table `users`

```sql
CREATE TABLE `users` (
  `id`                int(11)      NOT NULL AUTO_INCREMENT,
  `nom`               varchar(100) NOT NULL,
  `sexe`              varchar(50)  NOT NULL,
  `age`               varchar(10)  NOT NULL,
  `photo`             varchar(150) NOT NULL DEFAULT '',
  `email`             varchar(255) NOT NULL,
  `telephone`         varchar(20)  NOT NULL DEFAULT '',
  `mode_notification` enum('message','email')       NOT NULL DEFAULT 'message',
  `statut`            enum('actif','inactif')       NOT NULL DEFAULT 'actif',
  `role`              enum('utilisateur','admin')   NOT NULL DEFAULT 'utilisateur',
  `date_inscription`  datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `motDePasse`        varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

**Notes :**
- `sexe` est en varchar(50) dans la base SQL, mais en pratique seulement 'homme' ou 'femme' sont acceptés
- `age` est en varchar(10) dans la base SQL (au lieu d'un INT), ce qui est inhabituel
- `motDePasse` avec underscore (pas `mot_de_passe`)
- Vérification de l'unicité de l'email

#### Table `taches`

```sql
CREATE TABLE `taches` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `nom`         varchar(150) NOT NULL,
  `description` varchar(255) NOT NULL,
  `date`        date         NOT NULL,
  `heure`       time         NOT NULL,
  `statut`      enum('prevue','en_cours','terminee') NOT NULL DEFAULT 'prevue',
  PRIMARY KEY (`id`),
  KEY `idx_taches_user_date` (`user_id`, `date`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

**Notes :**
- `nom` pour le titre de la tâche (pas `titre`)
- Colonne `description` (255 caractères)
- Index sur `(user_id, date)`

#### Table `historique`

```sql
CREATE TABLE `historique` (
  `id`          int(11)      NOT NULL AUTO_INCREMENT,
  `user_id`     int(11)      NOT NULL,
  `action`      enum('ajout','modification','statut','suppression') NOT NULL,
  `tache_nom`   varchar(150) NOT NULL,
  `details`     varchar(255) NOT NULL DEFAULT '',
  `date_action` datetime     NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `idx_hist_user_date` (`user_id`, `date_action`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

**Notes :**
- `tache_nom` : le nom de la tâche est copié pour rester lisible après suppression
- Regroupé par date avec index

#### Table `notification`

```sql
CREATE TABLE `notification` (
  `id`           int(11)    NOT NULL AUTO_INCREMENT,
  `user_id`      int(11)    NOT NULL,
  `tache_id`     int(11)    DEFAULT NULL,
  `type`         enum('alerte','rappel')    NOT NULL,
  `canal`        enum('message','email')    NOT NULL,
  `message`      text       NOT NULL,
  `echeance`     datetime   DEFAULT NULL COMMENT 'Date/heure de la tâche visée par un rappel',
  `date_envoi`   datetime   NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `statut_envoi` enum('en_attente','envoyee','echouee') NOT NULL DEFAULT 'en_attente',
  `tentatives`   tinyint    NOT NULL DEFAULT 0,
  `lue`          tinyint(1) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `idx_notif_user` (`user_id`, `lue`, `date_envoi`),
  UNIQUE KEY `uniq_rappel` (`tache_id`, `type`, `echeance`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
```

**Notes :**
- `echeance` : date/heure de la tâche pour les rappels
- Contrainte unique pour éviter les doublons de rappel
- `statut_envoi` avec 3 états possibles

### 4.2 Relations

- `taches.user_id` → `users.id` (tâches appartenant à un utilisateur)
- `historique.user_id` → `users.id` (actions d'un utilisateur)
- `notification.user_id` → `users.id` (notifications d'un utilisateur)
- `notification.tache_id` → `taches.id` (rappel lié à une tâche, nullable)

---

## 5. Design et interface utilisateur

### 5.1 Identité visuelle

- **Palette** :
  - Primary (violet) : `#8B5CF6`
  - Deep (violet foncé) : `#6D28D9`
  - Pink : `#D946EF`
  - Light (fond clair) : `#FAF5FF`
  - Ink (texte foncé) : `#2E1065`
- **Polices** :
  - Corps de texte : "Plus Jakarta Sans" (sans-serif)
  - Accent manuscrit : "Caveat" (cursive)
- **Logo** : `assets/logo.png`

### 5.2 Structure des pages

#### Sidebar (ordinateur, 260px)
- Logo + nom DayFlow
- Navigation principale (4 liens pour utilisateur, 2 pour admin)
- Pied avec citation et bouton de déconnexion

#### Header (colle en haut)
- Logo pour mobile
- Barre de recherche avec Ctrl+K
- Cloche de notifications
- Photo de profil + nom de l'utilisateur

#### Navigation mobile (barre basse fixe)
- 4 icônes pour utilisateur, 2 pour admin

### 5.3 Spécificités Bootstrap vs Tailwind

Le projet utilise Tailwind CSS via CDN avec configuration personnalisée dans chaque page :
```javascript
tailwind.config = {
  theme: { extend: {
    fontFamily: { sans: ['"Plus Jakarta Sans"', 'sans-serif'], hand: ['Caveat', 'cursive'] },
    colors: { df: { primary: '#8B5CF6', deep: '#6D28D9', pink: '#D946EF', light: '#FAF5FF', ink: '#2E1065' } }
  }}
}
```

Les couleurs personnalisées sont préfixées par `df-` (ex: `df-primary`, `df-deep`, `df-pink`, `df-light`, `df-ink`).

---

## 6. Points de préparation pour le paiement et SMS (à ne pas implémenter maintenant)

### 6.1 FedaPay (paiement)

**État : Préparé, non implémenté**

- La colonne `statut` existe dans la table `users` avec les valeurs 'actif'/'inactif'
- À la connexion, les comptes non actifs sont refusés
- À l'inscription, le compte est créé 'actif' immédiatement (car FedaPay n'est pas branché)
- Documenté dans le mémoire comme fonctionnalité n°1 non faite volontairement
- La table `paiement` est mentionnée comme devant être ajoutée avec FedaPay

**Code préparé :**
- Contrôle `if($utilisateur['statut'] !== 'actif')` dans `traitement_connexion.php`
- Mention "le paiement n'est pas encore branché" dans `traitement_inscription.php`

### 6.2 SMS

**État : Préparé, non implémenté**

- La fonction `livrerNotification()` dans `php/notifications.php` a un commentaire explicite :
  > "un fournisseur SMS pourra être branché ici plus tard"
- Canal 'message' actuellement impliqué comme "message dans l'application (cloche)"
- La fonction est conçue pour être étendue : si canal = 'email', envoi d'e-mail ; sinon, retourne true (message dans l'app)

---

## 7. Écarts entre le code, le SQL et le PDF

### 7.1 Écarts identifiés

#### 7.1.1 Champ `sexe` en varchar(50) au lieu de ENUM

- **SQL** : `sexe varchar(50) NOT NULL` (dans `dayflow_db.sql`)
- **Code** : Validation stricte dans `traitement_inscription.php` avec `in_array($sexe, ['homme', 'femme'], true)`
- **Écart** : Le SQL accepte n'importe quel texte jusqu'à 50 caractères, mais le code PHP restreint à 'homme' ou 'femme'. C'est un écart de validation entre la base et l'application.

#### 7.1.2 Champ `age` en varchar(10) au lieu de INT

- **SQL** : `age varchar(10) NOT NULL` (dans `dayflow_db.sql`)
- **Code** : Validation numérique avec `ctype_digit($age) || (int) $age < 1 || (int) $age > 120`
- **Écart** : Stocké comme texte alors qu'il s'agit d'une valeur numérique. Peut poser problème pour les tris ou calculs futurs. D'après le PDF, l'âge est bien un entier dans le diagramme de classes (figure 8).

#### 7.1.3 Colones `motDePasse` vs convention Laravel

- **SQL/Code** : `motDePasse` (camelCase)
- **Convention Laravel** : `password` (snake_case)
- **Écart** : À normaliser lors de la migration vers Laravel, tout en conservant les données existantes.

#### 7.1.4 Colones `nom` vs `titre` pour les tâches

- **SQL** : `nom` dans la table `taches` (et `historique.tache_nom`)
- **Code** : Le formulaire utilise `titre` comme nom du champ, mais la base stocke dans `nom`
- **Écart** : Incohérence de nomenclature entre le formulaire (titre) et la base (nom). A predatory be normalized in Laravel.

#### 7.1.5 Colonne `date` dans `taches`

- **SQL** : `date date NOT NULL` (mot-clé SQL réservé)
- **Code** : Accès via `$t['date']` ou dans des requêtes avec `` `date` `` (backticks)
- **Écart** : Le nom de colonne `date` est un mot réservé SQL. Utilisé avec des backticks dans le code. À renommer en `date_tache` ou similaire dans Laravel.

#### 7.1.6 Galerie d'images vs upload unique

- **SQL** : `photo varchar(150) NOT NULL DEFAULT ''`
- **Code** : Une seule photo de profil par utilisateur
- **Écart** : Le PDF mentionne "photos déjà présentes dans uploads/" dans le guide d'installation, suggérant un système de gestion d'images plus large qui n'est pas implémenté dans le code actuel.

#### 7.1.7 Mention "Statistiques" retirée

- **PDF/LISEZMOI.md** : "Lien 'Statistiques' retiré" des menus
- **Code** : Aucun lien vers une page de statistiques, les menus utilisateur n'ont pas cette option
- **Écart** : Cohérent entre code et documentation - la fonctionnalité a été retirée.

#### 7.1.8 Seed data avec auto-increment explicites

- **SQL** : Dans `dayflow_db.sql`, les INSERT spécifient les IDs explicites (1, 2, 3 pour users ; 8 pour taches)
- **Code** : Dans la migration, les auto-increments sont réinitialisés : `ALTER TABLE users AUTO_INCREMENT = 12`, `ALTER TABLE taches AUTO_INCREMENT = 9`
- **Écart** : Les IDs de seed sont non séquentiels (tâche ID=8 pour user_id=1). À conserver ou adapter selon les besoins dans le seeder Laravel.

#### 7.1.9 Fuseau horaire codé en dur

- **Code** : `date_default_timezone_set('Africa/Porto-Novo')` dans `connectdb.php` et inclusivement dans toutes les pages
- **PDF** : Mention du fuseau horaire Bénin (UTC+1)
- **Écart** : Aucun écart - cohérent. À configurer via `config/app.php` timezone dans Laravel.

#### 7.1.10 Code CSRF vs Laravel

- **Code actuel** : Jetons stockés manuellement en session (`$_SESSION['csrf']`)
- **Laravel** : Utilise `@csrf` blade directive avec middleware intégré
- **Écart** : À migrer vers le système CSRF de Laravel.

#### 7.1.11 Session vs Auth Laravel

- **Code actuel** : Session PHP native avec `$_SESSION['user']`
- **Laravel** : Système d'authentification avec guards, providers, etc.
- **Écart** : Migration vers Laravel Breeze/Jetstream ou auth manuelle avec Eloquent.

#### 7.1.12 Uploads dans dayflow/uploads/ vs Laravel storage

- **Code actuel** : Fichiers uploadés dans `dayflow/uploads/` avec `.htaccess` pour interdiction d'exécution PHP
- **Laravel** : Utilise `storage/app/public` avec `php artisan storage:link`
- **Écar** : À migrer vers le système de stockage de Laravel.

### 7.2 Points non documentés ou absents

- Aucune page "Mot de passe oublié" n'est implémentée (le lien existe dans la connexion mais pointe vers "#")
- Aucune fonctionnalité de "remember me" complète (seulement un cookie email, pas de token sécurisé)
- La recherche dans la barre (Ctrl+K) est uniquement côté client avec filtration JavaScript, pas de recherche serveur

---

## 8. Points de sécurité

### 8.1 Implémentés

- **Hachage des mots de passe** : `password_hash()` avec PASSWORD_DEFAULT (bcrypt)
- **Vérification CSRF** : jetons dans tous les formulaires POST
- **Session fixation** : `session_regenerate_id(true)` à la connexion
- **Upload sécurisé** :
  - Vérification MIME réelle avec finfo (pas seulement l'extension)
  - Limite 2 Mo
  - Nom aléatoire (random_bytes)
  - `.htaccess` dans uploads/ pour interdire l'exécution PHP
- **Validation serveur** complète pour tous les formulaires
- **Anti-double-validation** : vérification des doublons (email unique, rappel unique)

### 8.2 Points à améliorer dans Laravel

- Remplacer les sessions natives par le système d'authentification de Laravel
- Utiliser les middlewares CSRF et auth de Laravel
- Implémenter les contrôles d'accès via gates/policies
- Validation avec les Form Requests de Laravel
- Stockage des fichiers via Laravel Storage

---

## 9. Plan de migration vers Laravel

### 9.1 Étapes principales

1. **Analyse** (cette documentation) ✓
2. **Configuration Laravel + Inertia + Vue 3** :
   - Installer Inertia.js et Vue 3 dans le projet Laravel existant
   - Configurer les middleware d'authentification et CSRF
   - Configurer Tailwind CSS (déjà présent via Vite)
3. **Migrations, modèles et seeders** (basés sur `dayflow_db.sql`) :
   - Table `users` avec adaptation des noms de colonnes (snake_case)
   - Table `taches` avec relation vers users
   - Table `historique` avec relation vers users
   - Table `notification` avec relations
   - Seeders avec les utilisateurs de départ
4. **Réécriture des fonctionnalités** (page par page) :
   - Connexion/Inscription (avec auth Laravel)
   - Espace utilisateur (accueil, tâches, historique, profil)
   - Notifications (cloche, API, rappels)
   - Espace administrateur (utilisateurs, alertes)
5. **Design** : Reprendre le design Tailwind existant avec les mêmes couleurs et composants

### 9.2 Adaptations spécifiques

- Renommer `motDePasse` → `password` dans le modèle User
- Renommer `nom` (tâches) → `titre` ou garder `nom` (décision à prendre)
- Renommer `date` (tâches) → `date_tache` pour éviter le mot réservé
- Adapter `sexe` et `age` : varchar → enum/INT selon décision
- Migrer vers Laravel Storage pour les photos de profil
- Garder les mêmes règles de gestion des rôles et statuts

### 9.3 Non inclus dans cette migration

- FedaPay (paiement) - à ajouter plus tard
- SMS - à ajouter plus tard
- Tableau de bord admin avancé (graphiques, etc.) - pas dans le code actuel

---

## 10. Liste complète des fichiers à migrer

### Fonctionnalité utilisateur
- `user/index.php` → Accueil avec statistiques et tâches du jour
- `user/taches.php` → Liste complète des tâches avec filtres et recherche
- `user/historique.php` → Historique des actions et tâches passées
- `user/profil.php` → Paramètres du profil et notifications
- `user/partials/notifications.php` → Cloche de notifications
- `user/partials/layout_debut.php` → En-tête commun des pages utilisateur
- `user/partials/layout_fin.php` → Pied de page commun

### Traitements utilisateur
- `php/traitement_ajout.php` → Ajout de tâche
- `php/traitement_update.php` → Modification/changement de statut
- `php/traitement_delete.php` → Suppression de tâche
- `php/traitement_historique.php` → Fonctions historiques (lecture, enregistrement)
- `php/traitement_read.php` → Fonctions de lecture des tâches
- `php/api_notifications.php` → API JSON de la cloche
- `php/notifications.php` → Fonctions de notification et rappels
- `php/rappels.php` → Script de génération des rappels (planificateur)
- `php/config.php` → Configuration (email, rappels, tentatives)
- `php/logout.php` → Déconnexion

### Fonctionnalité administrateur
- `admin/index.php` → Liste et gestion des utilisateurs
- `admin/alertes.php` → Suivi des alertes envoyées
- `admin/traitement_utilisateur.php` → Ajout/suppression d'utilisateurs
- `admin/traitement_alerte.php` → Envoi d'alertes et relance
- `admin/partials/garde.php` → Garde de sécurité admin
- `admin/partials/layout_debut.php` → En-tête commun admin
- `admin/partials/layout_fin.php` → Pied de page commun admin

### Authentification
- `connexion.php` → Page de connexion
- `inscription.php` → Page d'inscription
- `php/traitement_connexion.php` → Traitement connexion
- `php/traitement_inscription.php` → Traitement inscription

### Configuration
- `php/connectdb.php` → Connexion PDO à MySQL
- `php/config.php` → Constantes de configuration

### Actifs
- `assets/logo.png` → Logo DayFlow
- `uploads/` → Photos de profil des utilisateurs
- `uploads/.htaccess` → Protection contre exécution PHP
