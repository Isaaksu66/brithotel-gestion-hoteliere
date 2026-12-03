# 🏨 Brit Hotel : réservation en ligne & back-office de gestion hôtelière

Application **Laravel 12** pour une chaîne d'hôtels : un **site public** où les clients réservent leurs chambres, et un **back-office** où les administrateurs et les gérants d'hôtel pilotent l'activité.

Projet réalisé en **BTS SIO, option SLAM**.

## ✨ Fonctionnalités

### Back-office (`/admin`)
| Module | Ce qu'on peut faire |
|---|---|
| **Connexion sécurisée** | Mots de passe hachés (bcrypt), limitation à 5 tentatives par minute, régénération de session |
| **Rôles** | `admin` (tous les hôtels) / `gerant` (uniquement son hôtel). Contrôlé par un middleware et vérifié dans chaque contrôleur |
| **Tableau de bord** | Taux d'occupation du soir, réservations à venir, chiffre d'affaires du mois, graphique des réservations sur 6 mois, prochaines arrivées |
| **Hôtels** | Création, modification, suppression (bloquée s'il existe des réservations), équipements |
| **Chambres** | Ajout (numéro unique par hôtel), suppression bloquée si la chambre a un historique |
| **Réservations** | Liste paginée avec filtres (hôtel, client, statut, période), détail avec calcul du montant, annulation, **export CSV** pour Excel |
| **Clients** | Recherche, fiche client avec historique et total dépensé |
| **Comptes & accès** | Création des comptes gérants et admins, activation / désactivation |
| **Journal d'activité** | Chaque action (connexion, modification, annulation, export…) est historisée |

### Site public
Liste et fiche des hôtels, création de compte, connexion, réservation avec recherche des chambres libres sur une période, « Mes réservations ».

## 🛠️ Technologies

PHP 8.2+ · Laravel 12 · Eloquent ORM · Blade · MySQL · Bootstrap 5

## 🗂️ Architecture

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/              # back-office
│   │   │   ├── AdminController.php       # classe mère : droits admin / gérant, journal
│   │   │   ├── AuthController.php
│   │   │   ├── TableauBordController.php
│   │   │   ├── HotelController.php
│   │   │   ├── ChambreController.php
│   │   │   ├── ReservationController.php
│   │   │   ├── ClientController.php
│   │   │   └── AdministrateurController.php
│   │   └── ...                 # site public
│   └── Middleware/AdminConnecte.php
└── Models/                     # Hotel, Chambre, Reservation, Client, Administrateur, Journal...
resources/views/admin/          # vues Blade du back-office
```

Base de données : `hotels`, `chambres`, `reservations`, `chambre_reservation` (n-n), `clients`, `equipements`, `equipement_hotel` (n-n), `photos`, plus les tables du back-office `administrateurs` et `journal`.

## 🚀 Installation

```bash
composer install
cp .env.example .env
php artisan key:generate
```

1. Créer une base MySQL et importer `database/bdhotel_nom1nom2.sql`, puis renseigner `DB_DATABASE` dans `.env`.
2. Créer les tables du back-office : `php artisan migrate` (ou importer `database/backoffice.sql`).
3. Renseigner `ADMIN_MAIL` et `ADMIN_PASSWORD` dans `.env`, puis créer le compte administrateur : `php artisan db:seed`.
4. Lancer `php artisan serve` :
   - site public : http://127.0.0.1:8000/
   - back-office : http://127.0.0.1:8000/admin

## 👤 Auteur

**Isa Aksu** ([@Isaaksu66](https://github.com/Isaaksu66)), étudiant en BTS SIO SLAM
