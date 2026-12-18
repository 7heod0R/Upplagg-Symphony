# Upplägg – Symfony

Application web de planification des projets de meubles et d'objets de la société **Upplägg**, développée avec **Symfony 7.4** dans le cadre du BTS SIO option SLAM (Bloc 3).

Elle permet de gérer les **projets** de conception, les **matériaux** qu'ils utilisent et les **espaces** de showroom où ils sont exposés. Toutes les actions des utilisateurs sont tracées par un système de **logs d'activité**.

---

## Fonctionnalités

- **Projets** : création, consultation, modification, suppression, avec le schéma de fabrication et la liste des matériaux utilisés
- **Matériaux** : CRUD complet, avec les projets qui les utilisent
- **Espaces** : CRUD complet, avec les projets exposés
- **Logs d'activité** : chaque action est enregistrée avec l'utilisateur, la fonctionnalité utilisée, la table concernée, le type d'opération (Create, Read, Update, Delete) et la date

## Technologies

| Outil | Version |
|---|---|
| PHP | 8.2 ou plus |
| Symfony | 7.4 |
| Doctrine ORM + Migrations | 3.x |
| Twig | 3.x |
| Base de données | MySQL / MariaDB |

---

## Modèle de données

### Partie métier

```
Espace (id, nomE)  1 ──── 0..*  Projet (id, nomP, schemaP)  0..* ──── 0..*  Materiau (id, nomM)
```

- Un **espace** expose plusieurs projets, un projet appartient à un seul espace.
- Un **projet** utilise plusieurs matériaux, un matériau peut servir à plusieurs projets (table de liaison `projet_materiau`).

### Partie logs d'activité

Les classes de log sont préfixées par **L** pour ne pas les confondre avec les classes métier.

```
                 LUtilisateur (login, role)
                          1
                          │
                         0..*
LControleur (nomC) 1 ── LLog (dateHeure, message) ── 1 LAcces (libelleA)
                         0..*
                          │
                         0..1
                    LTable (nomT)
```

| Classe | Rôle | Exemples de valeurs |
|---|---|---|
| `LLog` | Une action d'un utilisateur, ou une erreur | – |
| `LUtilisateur` | Utilisateur suivi, créé automatiquement à son premier log | `anonyme` / `PUBLIC` |
| `LControleur` | Fonctionnalité utilisée | `EspaceController`, `ProjetController` |
| `LTable` | Table impactée par l'action | `espace`, `materiau`, `projet` |
| `LAcces` | Type d'opération | `Create`, `Read`, `Update`, `Delete` |

---

## Installation

### 1. Récupérer le projet

```bash
git clone https://github.com/7heod0R/Upplagg-Symphony.git upplagg
cd upplagg
composer install
```

### 2. Configurer la base de données

Créer un fichier `.env.local` à la racine (il n'est **jamais** envoyé sur Git) :

```dotenv
DATABASE_URL="mysql://UTILISATEUR:MOTDEPASSE@127.0.0.1:3306/NOM_BASE?serverVersion=10.11.2-MariaDB&charset=utf8mb4"
```

### 3. Créer la base et les tables

```bash
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate
```

Si votre compte MySQL ne peut pas créer de base, créez-la avec votre outil d'administration (phpMyAdmin…), puis lancez seulement la migration.

### 4. Insérer les valeurs de référence des logs

```bash
php bin/console dbal:run-sql "INSERT INTO l_acces (libelle_a) VALUES ('Create'), ('Read'), ('Update'), ('Delete')"
php bin/console dbal:run-sql "INSERT INTO l_table (nom_t) VALUES ('espace'), ('materiau'), ('projet')"
php bin/console dbal:run-sql "INSERT INTO l_controleur (nom_c) VALUES ('IndexController'), ('EspaceController'), ('MateriauController'), ('ProjetController')"
```

### 5. Lancer l'application

```bash
symfony server:start
```

Puis ouvrir http://127.0.0.1:8000. Sur un serveur Apache, la racine web doit pointer sur le dossier `public/`.

---

## Pages disponibles

| Page | Adresse |
|---|---|
| Accueil | `/` |
| Liste / ajout des espaces | `/espace/liste`, `/espace/new` |
| Liste / ajout des matériaux | `/materiau/liste`, `/materiau/new` |
| Liste / ajout des projets | `/projet/liste`, `/projet/new` |
| Détail, modification, suppression | `/{espace\|materiau\|projet}/detail/{id}`, `/upd/{id}`, `/del/{id}` |

La liste complète s'obtient avec `php bin/console debug:router`.

---

## Utiliser les logs d'activité

La méthode `enregistrerLog()` de `src/Repository/LLogRepository.php` enregistre une action :

```php
public function enregistrerLog(
    string $login,
    string $role,
    string $nomControleur,
    ?string $nomTable,
    string $libelleAcces,
    ?string $message = null
): LLog
```

- Si l'utilisateur n'a encore jamais été enregistré, il est **créé**. Sinon, l'existant est **réutilisé**.
- Le contrôleur, la table et le type d'accès doivent exister en base (étape 4 de l'installation).

Exemple dans un contrôleur (voir `EspaceController`) :

```php
$entityManager->getRepository(LLog::class)
    ->enregistrerLog('anonyme', 'PUBLIC', 'EspaceController', 'espace', 'Create', 'Espace n°3 créé');
```

Pour consulter les logs de façon lisible :

```bash
php bin/console dbal:run-sql "SELECT l.id, l.date_heure, u.login, c.nom_c, t.nom_t, a.libelle_a, l.message FROM l_log l JOIN l_utilisateur u ON u.id = l.un_utilisateur_id JOIN l_controleur c ON c.id = l.un_controleur_id LEFT JOIN l_table t ON t.id = l.une_table_id JOIN l_acces a ON a.id = l.un_acces_id ORDER BY l.id"
```

---

## Structure du projet

```
src/
├── Controller/   Index, Espace, Materiau, Projet
├── Entity/       Espace, Materiau, Projet + LLog, LUtilisateur, LControleur, LTable, LAcces
├── Form/         EspaceType, MateriauType, ProjetType
└── Repository/   LLogRepository (enregistrerLog, derniersLogs)
templates/
├── base.html.twig          mise en page commune (menu, logo)
├── default/                accueil
└── espace/ materiau/ projet/   vues new, liste, detail, upd
migrations/       création des tables
public/images/    logo
```

---

## Auteur

Projet réalisé par **[7heod0R](https://github.com/7heod0R)**, BTS SIO option SLAM.
