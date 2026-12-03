# Brit Hotel – Phase 2 (Laravel 12 + Eloquent + Bootstrap)

## Installation de la base
1. Dans phpMyAdmin (WAMP/XAMPP/Laragon), créer la base `bdhotel_nom1nom2` (remplacer nom1nom2 par vos noms).
2. Importer le script `bdhotel_nom1nom2.sql` dans cette base.
3. Dans le fichier `.env`, mettre le même nom dans `DB_DATABASE=`.

## Lancer le site
```
cd brithotel
php artisan serve
```
Puis ouvrir http://127.0.0.1:8000/

## Comptes de test
Mot de passe = `password` + id. Exemple : kevin.giraud@gmail.com / password1

## Organisation MVC
| User story | Route | Contrôleur | Vue |
|---|---|---|---|
| US1 – Liste des hôtels | `/` | HotelController@listerHotels | vuehotels |
| US2 – Fiche d'un hôtel (liste déroulante) | `/hotel` | HotelController@detailHotel | vuehotel |
| US3 – Créer un compte | `/inscription` | ClientController@clientSaisir / clientCreer | vueinscription |
| US4 – Connexion / déconnexion | `/connexion`, `/deconnexion` | ClientController@connexion / deconnexion | vueconnexion + menu de layout |
| US5 – Réserver | `/reservation` | ReservationController@reservationSaisir / reservationCreer | vuereservation |
| US6 – Mes réservations | `/mesreservations` | ReservationController@mesReservations | vuemesreservations |

Modèles (app/Models) : Hotel, Chambre, Client, Equipement, Photo, Reservation.
Les images sont dans `public/images`. Bootstrap est intégré dans `resources/views/layout.blade.php`.

Le client connecté est gardé en session (`client_id`, `client_nom`). Les sessions sont stockées
dans des fichiers (`SESSION_DRIVER=file`), il n'y a donc aucune table à ajouter à la base fournie.
