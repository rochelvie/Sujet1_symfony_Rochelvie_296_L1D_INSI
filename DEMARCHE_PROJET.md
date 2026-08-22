# 📋 DÉMARCHE DE DÉVELOPPEMENT - Gestion des Étudiants

## **Projet : Application Web Symfony de Gestion des Étudiants**

---

## **PHASE 1 : ANALYSE DU CAHIER DES CHARGES**

### 🎯 Objectif principal
Développer une application web permettant de gérer une liste d'étudiants (CRUD complet) avec authentification administrateur et moteur de recherche.

### 📋 Fonctionnalités requises
1. **Authentification administrateur** - Contrôle d'accès par rôles
2. **Ajouter un étudiant** - Création via formulaire
3. **Modifier un étudiant** - Mise à jour des données
4. **Supprimer un étudiant** - Suppression sécurisée
5. **Rechercher un étudiant** - Recherche multi-critères
6. **Afficher la liste** - Tableau complet des étudiants

### 📊 Données à gérer
**Étudiant** :
- ID (clé primaire)
- Nom
- Prénom
- Email
- Classe
- Date de naissance
- Date de création
- Date de modification

**Administrateur** :
- ID (clé primaire)
- Email (unique)
- Mot de passe (hashé)
- Rôle (ROLE_ADMIN)

---

## **PHASE 2 : CONCEPTION (ARCHITECTURE)**

### 🏗️ Architecture globale

```
┌─────────────────────────────────────────────────────────────┐
│                    NAVIGATEUR (CLIENT)                       │
│              Interface Twig + Bootstrap 5                    │
└──────────────────────┬──────────────────────────────────────┘
                       │ HTTP (GET/POST)
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                 COUCHE PRÉSENTATION                          │
│        Templates Twig (index, show, new, edit)              │
│                  + Formulaires HTML                          │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                  COUCHE MÉTIER                               │
│              Contrôleurs Symfony                             │
│          (EtudiantController)                                │
│      - Routes CRUD                                           │
│      - Logique métier                                        │
│      - Gestion des formulaires                               │
│      - Authentification (IsGranted)                          │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│                 COUCHE ENTITÉS                               │
│      Modèles ORM Doctrine                                    │
│      - Etudiant.php                                          │
│      - User.php                                              │
│      + Validations                                           │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│              COUCHE DONNÉES                                  │
│      Repositories + Requêtes BD                             │
│      - EtudiantRepository                                    │
│      - Méthodes de recherche                                 │
└──────────────────────┬──────────────────────────────────────┘
                       │
                       ▼
┌─────────────────────────────────────────────────────────────┐
│           BASE DE DONNÉES (SQLite)                           │
│        Tables : etudiant, user                              │
└─────────────────────────────────────────────────────────────┘
```

### 🔐 Flux d'authentification
```
1. Utilisateur arrive sur /etudiant/
2. Vérification du rôle ROLE_ADMIN (#[IsGranted('ROLE_ADMIN')])
3. Si pas connecté → Redirection vers /login
4. Si connecté + ROLE_ADMIN → Accès accordé
5. Si connecté sans ROLE_ADMIN → Accès refusé
```

### 🔄 Flux CRUD (Ajouter un étudiant)
```
1. GET /etudiant/new → Afficher formulaire vide
2. Utilisateur remplit le formulaire
3. POST /etudiant/new → Contrôleur reçoit les données
4. Validation du formulaire
5. Si valide : Créer entité Etudiant + Persist en BD
6. Redirection vers /etudiant/ + message succès
```

### 🔍 Flux de recherche
```
1. Utilisateur saisit terme dans barre de recherche
2. GET /etudiant/?search=terme
3. Contrôleur appelle searchByNomOrPrenom(terme)
4. Repository exécute requête SQL LIKE
5. Affichage des résultats filtrés
```

---

## **PHASE 3 : STRUCTURE DU PROJET**

### 📁 Arborescence planifiée

```
Sujet1_symfony_Rochelvie_296_L1D_INSI/
│
├── src/
│   ├── Entity/                          ← Modèles ORM
│   │   ├── Etudiant.php                ← Entité étudiant
│   │   └── User.php                    ← Entité administrateur
│   │
│   ├── Controller/
│   │   └── EtudiantController.php       ← Routes CRUD + logique
│   │
│   ├── Form/
│   │   └── EtudiantType.php             ← Formulaire Bootstrap
│   │
│   ├── Repository/
│   │   ├── EtudiantRepository.php       ← Requêtes BD + search
│   │   └── UserRepository.php
│   │
│   ├── Security/
│   │   └── AppAuthenticator.php         ← Authentification
│   │
│   └── Kernel.php                       ← Noyau Symfony
│
├── templates/                           ← Vues Twig
│   ├── base.html.twig                  ← Layout principal
│   └── etudiant/
│       ├── index.html.twig             ← Liste + recherche
│       ├── show.html.twig              ← Détails
│       ├── new.html.twig               ← Formulaire création
│       └── edit.html.twig              ← Formulaire modification
│
├── config/
│   ├── packages/
│   │   ├── security.yaml               ← Authentification
│   │   ├── doctrine.yaml               ← BD
│   │   ├── framework.yaml              ← Framework
│   │   └── twig.yaml                   ← Templates
│   ├── services.yaml                   ← Services DI
│   └── routes.yaml                     ← Routes (auto)
│
├── public/
│   └── index.php                       ← Point d'entrée
│
├── var/
│   └── data.db                         ← Base de données
│
└── composer.json                       ← Dépendances
```

---

## **PHASE 4 : CONCEPTION DÉTAILLÉE**

### 🎨 Entité ETUDIANT

```
┌─────────────────────────────────────┐
│       ETUDIANT                      │
├─────────────────────────────────────┤
│ - id: INT (PK, AI)                 │
│ - nom: VARCHAR(100) NOT NULL       │
│ - prenom: VARCHAR(100) NOT NULL    │
│ - email: VARCHAR(255) UNIQUE       │
│ - classe: VARCHAR(50) NOT NULL     │
│ - dateNaissance: DATE NOT NULL     │
│ - createdAt: DATETIME DEFAULT NOW  │
│ - updatedAt: DATETIME (nullable)   │
├─────────────────────────────────────┤
│ Contraintes :                       │
│ - Email valide                      │
│ - Tous les champs requis            │
│ - Unicité de l'email                │
└─────────────────────────────────────┘
```

### 👤 Entité USER

```
┌─────────────────────────────────────┐
│       USER                          │
├─────────────────────────────────────┤
│ - id: INT (PK, AI)                 │
│ - email: VARCHAR(180) UNIQUE       │
│ - roles: JSON (["ROLE_ADMIN"])     │
│ - password: VARCHAR(255) (hashé)   │
│ - createdAt: DATETIME DEFAULT NOW  │
├─────────────────────────────────────┤
│ Contraintes :                       │
│ - Email unique et valide            │
│ - Mot de passe hashé (Argon2)      │
└─────────────────────────────────────┘
```

### 📑 Routes planifiées

| Méthode | Route | Action | Données |
|---------|-------|--------|---------|
| GET | `/etudiant/` | Afficher liste + recherche | `?search=terme` |
| GET | `/etudiant/new` | Afficher formulaire création | — |
| POST | `/etudiant/new` | Créer étudiant | Formulaire POST |
| GET | `/etudiant/{id}` | Afficher détails | Paramètre `{id}` |
| GET | `/etudiant/{id}/edit` | Afficher formulaire modification | Paramètre `{id}` |
| POST | `/etudiant/{id}/edit` | Modifier étudiant | Formulaire POST |
| POST | `/etudiant/{id}/delete` | Supprimer étudiant | CSRF token |

### 🔒 Sécurité

**Access Control** :
- Toutes les routes `/etudiant/*` : `#[IsGranted('ROLE_ADMIN')]`
- Protection CSRF sur tous les formulaires POST
- Token CSRF requis pour suppression
- Validation côté serveur

**Authentification** :
- Entity-based (email/password)
- Session storage
- Hash Argon2 pour les mots de passe

---

## **PHASE 5 : FONCTIONNALITÉS DÉTAILLÉES**

### ✏️ AJOUTER UN ÉTUDIANT

**Processus** :
1. Clic sur "Ajouter étudiant"
2. Affichage formulaire vide
3. Utilisateur remplit : nom, prénom, email, classe, date
4. Soumission
5. Validation (contraintes Symfony)
6. Création entité Etudiant
7. Persistance en BD
8. Redirection vers liste + message succès

**Validation** :
- Nom : 2-100 caractères
- Prénom : 2-100 caractères
- Email : format valide + unique
- Classe : requis
- Date : format date valide

---

### 🔍 RECHERCHER UN ÉTUDIANT

**Processus** :
1. Utilisateur saisit terme (nom/prénom/email/classe)
2. Clic "Rechercher"
3. Requête GET avec paramètre `search=terme`
4. Contrôleur appelle `repository->searchByNomOrPrenom(terme)`
5. Repository exécute :
   ```sql
   SELECT * FROM etudiant 
   WHERE nom LIKE '%terme%' 
   OR prenom LIKE '%terme%'
   OR email LIKE '%terme%'
   OR classe LIKE '%terme%'
   ```
6. Résultats affichés dans tableau
7. Option "Réinitialiser recherche" visible

**Cas limites** :
- Aucun résultat : message "Aucun étudiant trouvé"
- Recherche vide : affiche tous les étudiants
- Insensible à la casse

---

### ✏️ MODIFIER UN ÉTUDIANT

**Processus** :
1. Clic "Modifier" dans liste
2. Formulaire pré-rempli avec données actuelles
3. Utilisateur modifie champs
4. Soumission
5. Validation
6. Mise à jour entité
7. Flush en BD
8. Redirection + message succès

**Champs modifiables** : tous sauf l'ID

---

### 🗑️ SUPPRIMER UN ÉTUDIANT

**Processus** :
1. Clic "Supprimer"
2. Affichage confirmation JavaScript
3. Soumission formulaire POST
4. Vérification CSRF token
5. Suppression entité
6. Flush en BD
7. Redirection + message succès

**Sécurité** :
- CSRF token obligatoire
- Confirmation client (confirm())
- Pas de suppression en GET (risque CSRF)

---

### 📄 AFFICHER DÉTAILS

**Processus** :
1. Clic "Voir"
2. Affichage page détail complet
3. Tous les champs de l'étudiant
4. Dates formatées (JJ/MM/AAAA)
5. Boutons : Modifier, Supprimer, Retour

---

## **PHASE 6 : INTERFACE UTILISATEUR**

### 🎨 Design

**Framework** : Bootstrap 5 (CDN)

**Thème** : Professionnel, épuré
- Barre de navigation sombre
- Cartes pour sections
- Tableaux striés
- Boutons colorés selon action
- Messages flash (succès/erreur)

### 📐 Layouts

**Layout principal** (base.html.twig) :
```
┌──────────────────────────────────────┐
│  NAVBAR (Gestion des Étudiants)     │
├──────────────────────────────────────┤
│                                      │
│     CONTENU PRINCIPAL                │
│     ({% block content %})             │
│                                      │
└──────────────────────────────────────┘
```

**Liste** (index.html.twig) :
```
┌──────────────────────────────────────┐
│ Titre + Bouton "Ajouter"            │
├──────────────────────────────────────┤
│ BARRE DE RECHERCHE                   │
│  [         Rechercher    ] [Chercher] │
├──────────────────────────────────────┤
│ TABLEAU DES ÉTUDIANTS                │
│ Colonnes : Nom | Email | Classe | ..│
│ Actions : Voir | Modifier | Supprimer│
└──────────────────────────────────────┘
```

**Formulaire** (new.html.twig / edit.html.twig) :
```
┌──────────────────────────────────────┐
│ Titre du formulaire                  │
├──────────────────────────────────────┤
│ [Nom .....................]          │
│ [Prénom ..................]          │
│ [Email ..................]           │
│ [Classe ..................]          │
│ [Date ..................]            │
├──────────────────────────────────────┤
│ [Créer] [Annuler]                    │
└──────────────────────────────────────┘
```

---

## **PHASE 7 : TECHNOLOGIES & DÉPENDANCES**

### 💻 Stack technique

| Couche | Technologie | Rôle |
|--------|-------------|------|
| Langage | PHP 8.2+ | Programmation backend |
| Framework | Symfony 7.0 | Routing, DI, Security |
| ORM | Doctrine 3.0 | Gestion BD (OOP) |
| BD | SQLite | Stockage données |
| Templates | Twig | Génération HTML |
| CSS | Bootstrap 5 | Design responsive |
| Validation | Symfony Validator | Validation données |
| Authentification | Symfony Security | Gestion rôles |

### 📦 Dépendances PHP

```json
{
  "php": ">=8.2",
  "symfony/framework-bundle": "^7.0",
  "symfony/security-bundle": "^7.0",
  "symfony/twig-bundle": "^7.0",
  "symfony/validator": "^7.0",
  "doctrine/doctrine-bundle": "^2.11",
  "doctrine/orm": "^3.0"
}
```

---

## **PHASE 8 : PLAN DE TEST**

### ✅ Tests unitaires (à considérer)

1. **Entité Etudiant** :
   - Créer entité avec données valides ✓
   - Rejeter données invalides ✓
   - Getter/Setter fonctionnent ✓

2. **Repository** :
   - `searchByNomOrPrenom()` retourne bons résultats ✓
   - `findAllOrderedByNom()` trie correctement ✓

3. **Contrôleur** :
   - Route accessible aux admins ✓
   - Refusée aux non-admins ✓
   - Formulaire valide ✓
   - Recherche fonctionne ✓

### 🧪 Tests manuels

1. **Création** : Ajouter étudiant valide → succès
2. **Recherche** : Chercher par nom → trouve résultat
3. **Modification** : Modifier étudiant → mise à jour OK
4. **Suppression** : Supprimer → confirmé OK
5. **Sécurité** : Accès sans auth → refusé
6. **Validation** : Email invalide → erreur

---

## **PHASE 9 : FICHIERS À CRÉER**

### ✍️ Checklist complète

```
[ ] composer.json                           ← Dépendances
[ ] .env                                    ← Config environnement
[ ] config/packages/
    [ ] security.yaml                       ← Authentification
    [ ] doctrine.yaml                       ← BD
    [ ] framework.yaml                      ← Framework
    [ ] twig.yaml                           ← Templates
[ ] config/services.yaml                    ← Services DI
[ ] config/routes.yaml                      ← Routes
[ ] src/Kernel.php                          ← Noyau
[ ] src/Entity/
    [ ] Etudiant.php                        ← Entité
    [ ] User.php                            ← Admin
[ ] src/Repository/
    [ ] EtudiantRepository.php              ← Requêtes
    [ ] UserRepository.php
[ ] src/Controller/
    [ ] EtudiantController.php              ← Routes + logique
[ ] src/Form/
    [ ] EtudiantType.php                    ← Formulaire
[ ] src/Security/
    [ ] AppAuthenticator.php                ← Auth
[ ] templates/
    [ ] base.html.twig                      ← Layout
    [ ] etudiant/
        [ ] index.html.twig                 ← Liste
        [ ] show.html.twig                  ← Détails
        [ ] new.html.twig                   ← Création
        [ ] edit.html.twig                  ← Modification
[ ] public/index.php                        ← Point entrée
[ ] bin/console                             ← CLI
```

---

## **PHASE 10 : COMMANDES D'INSTALLATION**

### ⚙️ Setup étape par étape

```bash
# 1. Installer dépendances
composer install

# 2. Créer BD
php bin/console doctrine:database:create

# 3. Créer tables
php bin/console doctrine:schema:update --force

# 4. Créer admin
php bin/console make:user

# 5. Lancer serveur
php bin/console server:run

# 6. Accès
# http://localhost:8000/etudiant/
```

---

## **RÉSUMÉ : DÉMARCHE COMPLÈTE**

### 📊 Vue d'ensemble

```
1. ANALYSE ← Comprendre cahier des charges
   ↓
2. CONCEPTION ← Architecture + flux
   ↓
3. STRUCTURE ← Créer arborescence
   ↓
4. ENTITÉS ← Models ORM (Etudiant, User)
   ↓
5. CONTRÔLEUR ← Routes CRUD + logique
   ↓
6. FORMULAIRE ← Validation + affichage
   ↓
7. REPOSITORY ← Requêtes BD + search
   ↓
8. TEMPLATES ← Interface Twig + Bootstrap
   ↓
9. CONFIG ← Sécurité + BD + Framework
   ↓
10. TESTS ← Valider tout fonctionne
    ↓
11. LIVRAISON ← App prête à l'emploi
```

---

**✨ APPLICATION PRÊTE À ÊTRE CODÉE ✨**

Cette démarche définit l'exacte stratégie de développement du projet Symfony.
