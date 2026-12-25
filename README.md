#  CovoitGo - Application de Covoiturage

CovoitGo est une application web de covoiturage développée avec **PHP**, **MySQL** et **Tailwind CSS**. Elle permet aux utilisateurs de publier des trajets, rechercher des destinations par ville et gérer leurs trajets selon leur mode (**Visiteur**, **Passager**, **Conducteur**).

---

## Structure du projet

Voici l'organisation exacte des fichiers et dossiers du projet :

```text
CovoitGo/
├── ERD/                # Diagramme Entité-Association (base de données)
├── UML/                # Diagramme de cas d'utilisation (Use Case)
├── add_trip.php        # Traitement d'ajout d'un trajet (Conducteur)
├── config.php          # Configuration et connexion à la base de données MySQL
├── delete_trip.php     # Traitement de suppression d'un trajet (Conducteur)
├── edit_trip.php       # Formulaire et traitement de modification d'un trajet
├── index.php           # Page principale (affichage dynamique selon le rôle)
├── login.php           # Traitement de connexion et choix du mode (Passager / Conducteur)
├── logout.php          # Déconnexion et destruction de la session
├── README.md           # Documentation du projet
├── regester.php        # Traitement d'inscription d'un nouvel utilisateur
├── reserve.php         # Module de réservation (à finaliser)
└── search_trips.php    # Logique de recherche des trajets par ville de départ et d'arrivée
```

---

## Fonctionnalités

### Fonctionnalités implémentées
- **Authentification & Sessions** :
  - Inscription (`regester.php`) avec nom, email, téléphone et mot de passe[cite: 3].
  - Connexion (`login.php`) avec choix du rôle de session (**Passager** ou **Conducteur**)[cite: 3].
  - Déconnexion (`logout.php`)[cite: 3].
- **Gestion des trajets (Conducteur)** :
  - Publication d'un nouveau trajet (`add_trip.php`) : ville de départ, ville d'arrivée, date, heure, prix et places disponibles[cite: 3].
  - Affichage de ses propres trajets publiés dans `index.php`[cite: 3].
  - Modification d'un trajet (`edit_trip.php`)[cite: 3].
  - Suppression d'un trajet (`delete_trip.php`) en méthode `POST` (avec suppression des réservations associées avant la suppression du trajet)[cite: 3].
- **Consultation & Recherche (Visiteur / Passager)** :
  - Affichage des trajets disponibles dans `index.php`[cite: 3].
  - Recherche des trajets par **ville de départ** et **ville d'arrivée** via `search_trips.php` (méthode `GET`)[cite: 3].

### ⏳ À venir (prochaines étapes)
- **Réservations** : Finalisation de `reserve.php` pour réserver une place, mettre à jour `available_seats` et afficher les réservations du passager et du conducteur[cite: 3].
- **Avis (Reviews)** : Ajout de la possibilité de laisser une note et un commentaire après un trajet réservé.

---

##  Technologies utilisées
- **Back-End** : PHP (sessions, superglobales `$_GET`, `$_POST`, `$_SESSION`)
- **Base de données** : MySQL (`users`, `trips`, `reservations`, `reviews`)
- **Front-End** : HTML5, Tailwind CSS
- **Conception** : Diagrammes UML et ERD (dans les dossiers `UML/` et `ERD/`)[cite: 3]

---

## Lancer le projet en local
1. Cloner ou placer le dossier `CovoitGo` sur votre machine[cite: 3].
2. Vérifier les paramètres de connexion à la base de données dans `config.php`[cite: 3].
3. Importer/créer les tables MySQL (`users`, `trips`, `reservations`, `reviews`).
4. Lancer le serveur local PHP (ex. sur `localhost:3000`) :
   ```bash
   php -S localhost:3000