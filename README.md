# 📚 Application Symfony - Gestion des Étudiants

Une application web complète de gestion des étudiants construite avec Symfony 7.0, offrant une interface simple et sécurisée pour gérer une liste d'étudiants.

## 🎯 Fonctionnalités

✅ **Authentification d'administrateur** - Seul l'admin connecté peut gérer les étudiants  
✅ **Ajouter un étudiant** - Formulaire complet avec validation  
✅ **Modifier un étudiant** - Mise à jour des informations  
✅ **Supprimer un étudiant** - Avec confirmation de sécurité  
✅ **Rechercher un étudiant** - Par nom, prénom, email ou classe  
✅ **Afficher la liste complète** - Tableau interactif avec actions  

## 📋 Cahier des charges

- **Entité Etudiant** : nom, prenom, email, classe, dateNaissance
- **Authentification** : Système de rôles (ROLE_ADMIN)
- **CRUD complet** : Create, Read, Update, Delete
- **Moteur de recherche** : Recherche multi-critères
- **Sécurité** : Protection CSRF, restriction d'accès via #[IsGranted('ROLE_ADMIN')]
- **Validation** : Données validées côté serveur

---

## 🚀 Étape 1 : Installation et Configuration du Projet

### Prérequis
- **PHP 8.2+** - [Télécharger](https://www.php.net/downloads)
- **Composer** - [Télécharger](https://getcomposer.org)
- **SQLite** - Inclus avec PHP

### Commandes d'installation

```bash
# 1. Accédez au répertoire du projet
cd "c:\Users\PC\Documents\Sujet1_symfony_Rochelvie_296_L1D_INSI"

# 2. Installez les dépendances Composer
composer install

# 3. Créez la base de données SQLite
php bin/console doctrine:database:create --if-not-exists

# 4. Créez les tables à partir des entités (migrations)
php bin/console doctrine:schema:update --force

# 5. Créez le premier administrateur (interactif)
php bin/console make:user

# 6. Lancez le serveur Symfony
php bin/console server:run
```

**OU** utilisez le serveur intégré PHP:
```bash
php -S localhost:8000 -t public/
```

Accédez à l'application : [http://localhost:8000](http://localhost:8000)

---

## 📁 Structure du Projet

```
Sujet1_symfony_Rochelvie_296_L1D_INSI/
├── src/
│   ├── Entity/
│   │   ├── Etudiant.php          ← Entité Étudiant
│   │   └── User.php              ← Entité Administrateur
│   ├── Controller/
│   │   └── EtudiantController.php ← Routes CRUD + logique
│   ├── Form/
│   │   └── EtudiantType.php      ← Formulaire d'ajout/modification
│   ├── Repository/
│   │   ├── EtudiantRepository.php ← Requêtes et recherche
│   │   └── UserRepository.php    ← Gestion users
│   └── Security/
│       └── AppAuthenticator.php  ← Authentification
├── templates/
│   ├── base.html.twig            ← Layout principal
│   └── etudiant/
│       ├── index.html.twig       ← Liste + recherche
│       ├── show.html.twig        ← Détails d'un étudiant
│       ├── new.html.twig         ← Formulaire création
│       └── edit.html.twig        ← Formulaire modification
├── config/
│   ├── packages/
│   │   ├── security.yaml         ← Configuration sécurité
│   │   ├── doctrine.yaml         ← Configuration BD
│   │   ├── framework.yaml        ← Framework config
│   │   └── twig.yaml             ← Twig config
│   └── routes.yaml               ← Routes (auto-générées)
├── public/
│   └── index.php                 ← Point d'entrée
├── var/
│   └── data.db                   ← Base de données SQLite
├── composer.json                 ← Dépendances PHP
└── README.md                     ← Ce fichier
```

---

## 💾 Étape 2 : Entité Etudiant (src/Entity/Etudiant.php)

Fichier déjà créé avec les champs :
- `id` (clé primaire, auto-incrémentée)
- `nom` (string, 100 caractères, requis)
- `prenom` (string, 100 caractères, requis)
- `email` (string, 255 caractères, unique, valide)
- `classe` (string, 50 caractères, requis)
- `dateNaissance` (date, requis)
- `createdAt` (timestamp)
- `updatedAt` (timestamp)

**Méthodes principales :**
- `getNomComplet()` - Retourne "Prénom Nom"
- Getters/Setters pour tous les champs
- Annotations Doctrine ORM
- Annotations Symfony Validator

---

## 🔍 Étape 3 : Méthode de Recherche (src/Repository/EtudiantRepository.php)

Méthode `searchByNomOrPrenom(string $searchTerm)` :
```php
/**
 * Recherche les étudiants par nom, prénom, email ou classe
 */
public function searchByNomOrPrenom(string $searchTerm): array {
    return $this->createQueryBuilder('e')
        ->where('e.nom LIKE :term')
        ->orWhere('e.prenom LIKE :term')
        ->orWhere('e.email LIKE :term')
        ->orWhere('e.classe LIKE :term')
        ->setParameter('term', '%' . $searchTerm . '%')
        ->orderBy('e.nom', 'ASC')
        ->addOrderBy('e.prenom', 'ASC')
        ->getQuery()
        ->getResult();
}
```

Autres méthodes :
- `findAllOrderedByNom()` - Tous les étudiants triés
- `findByClasse(string $classe)` - Étudiants d'une classe

---

## 🎮 Étape 4 : Contrôleur (src/Controller/EtudiantController.php)

Routes CRUD avec restriction `#[IsGranted('ROLE_ADMIN')]` :

| Route | Méthode | Action |
|-------|---------|--------|
| `/etudiant/` | GET | Liste + recherche |
| `/etudiant/new` | GET, POST | Ajouter un étudiant |
| `/etudiant/{id}` | GET | Afficher un étudiant |
| `/etudiant/{id}/edit` | GET, POST | Modifier un étudiant |
| `/etudiant/{id}/delete` | POST | Supprimer un étudiant |

**Sécurité :**
- Protection CSRF sur les formulaires
- Vérification du token avant suppression
- Restriction d'accès aux administrateurs

---

## 📋 Étape 5 : Formulaire (src/Form/EtudiantType.php)

Formulaire Bootstrap 5 avec les champs :
- Nom (TextType)
- Prénom (TextType)
- Email (EmailType)
- Classe (TextType)
- Date de naissance (DateType - date picker)

Validation côté serveur :
- Champs obligatoires
- Email valide
- Longueur minimale/maximale

---

## 🎨 Étape 6 : Templates Twig

### `templates/base.html.twig` - Layout principal
- Barre de navigation (navbar)
- Zone de contenu
- Affichage des messages flash (succès/erreur)
- Bootstrap 5 CDN

### `templates/etudiant/index.html.twig` - Liste + Recherche
- **Barre de recherche** multi-critères
- **Tableau** avec colonnes : Nom, Email, Classe, Date, Actions
- **Boutons** : Voir, Modifier, Supprimer
- Badge compteur du nombre d'étudiants
- Message si aucun résultat

### `templates/etudiant/show.html.twig` - Détails d'un étudiant
- Affichage formaté de tous les champs
- Boutons : Modifier, Supprimer, Retour

### `templates/etudiant/new.html.twig` - Création d'étudiant
- Formulaire d'ajout
- Boutons : Créer, Annuler

### `templates/etudiant/edit.html.twig` - Modification d'étudiant
- Formulaire pré-rempli
- Boutons : Enregistrer, Voir, Annuler

---

## 🔐 Authentification & Sécurité

### Configuration de sécurité (`config/packages/security.yaml`)
- Provider : Entity User basée sur email
- Authentification custom via `AppAuthenticator`
- Access Control : `/etudiant` nécessite `ROLE_ADMIN`

### Création d'un administrateur
```bash
php bin/console make:user
# Entrez un email et un mot de passe
```

### Connexion
L'application nécessite une route `/login` pour l'authentification (à implémenter selon vos besoins).

---

## 🛠️ Commandes Symfony Utiles

```bash
# Créer la base de données
php bin/console doctrine:database:create

# Créer les tables
php bin/console doctrine:schema:update --force

# Créer une migration
php bin/console make:migration

# Exécuter les migrations
php bin/console doctrine:migrations:migrate

# Créer un contrôleur
php bin/console make:controller

# Créer une entité
php bin/console make:entity

# Créer un formulaire
php bin/console make:form

# Vider le cache
php bin/console cache:clear

# Lister les routes
php bin/console debug:router

# Démarrer le serveur de développement
php bin/console server:run
```

---

## 📚 Fichiers Créés et Leur Rôle

| Fichier | Description |
|---------|-------------|
| `src/Entity/Etudiant.php` | Entité représentant un étudiant (ORM Doctrine) |
| `src/Entity/User.php` | Entité pour l'authentification admin |
| `src/Repository/EtudiantRepository.php` | Requêtes de base de données personnalisées |
| `src/Repository/UserRepository.php` | Gestion des utilisateurs |
| `src/Controller/EtudiantController.php` | Routes et logique métier CRUD |
| `src/Form/EtudiantType.php` | Formulaire Symfony avec validation |
| `templates/base.html.twig` | Template Twig principale (layout) |
| `templates/etudiant/*.twig` | Templates pour chaque action CRUD |
| `config/packages/security.yaml` | Configuration d'authentification |
| `config/packages/doctrine.yaml` | Configuration ORM/BD |
| `composer.json` | Dépendances PHP du projet |
| `.env` | Variables d'environnement |

---

## 🐛 Dépannage

### "Command 'composer' not found"
→ Installez Composer : https://getcomposer.org

### "SQLSTATE: Unable to open database file"
→ Vérifiez que le dossier `var/` est accessible et a les bonnes permissions

### "No matching public path"
→ Le projet doit être lancé depuis le répertoire `public/`

### Erreurs de validation du formulaire
→ Vérifiez les contraintes Symfony Validator dans l'entité Etudiant

---

## 📞 Support

Pour toute question ou problème :
1. Vérifiez les logs : `var/log/`
2. Lancez les commandes de debug Symfony
3. Consultez la documentation officielle : https://symfony.com/doc/current/

---

**Bonne chance avec votre projet de gestion d'étudiants! 🚀**
