<?php

require_once 'config.php';

$sql = "SELECT trips.*, users.name AS driver_name 
        FROM trips 
        JOIN users ON trips.driver_id = users.id";

$result = mysqli_query($connexion, $sql);
$trips = mysqli_fetch_all($result, MYSQLI_ASSOC);

print_r($trips);
?>


<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CovoitGo - Covoiturage au Maroc</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 text-gray-800 flex flex-col min-h-screen">

    <!-- Navbar -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="#recherche" class="text-2xl font-bold text-blue-600">CovoitGo</a>

            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="#recherche" class="text-gray-600 hover:text-blue-600">Trajets</a>
                <a href="#publier" class="text-gray-600 hover:text-blue-600">Publier un trajet</a>
                <a href="#mes-trajets" class="text-gray-600 hover:text-blue-600">Mes trajets</a>
                <a href="#reservations" class="text-gray-600 hover:text-blue-600">Réservations</a>

                <!-- Boutons Visiteur -->
                <div id="guestActions" class="flex items-center gap-2">
                    <button onclick="openModal('loginModal')" class="text-blue-600 border border-blue-600 px-4 py-2 rounded-lg hover:bg-blue-50 transition">
                        Connexion
                    </button>
                    <button onclick="openModal('registerModal')" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition">
                        Inscription
                    </button>
                </div>

                <!-- Boutons Utilisateur Connecté -->
                <div id="userActions" class="hidden flex items-center gap-3">
                    <span id="welcomeUser" class="text-gray-600 font-semibold"></span>
                    <button onclick="logoutUser()" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                        Déconnexion
                    </button>
                </div>
            </div>
        </div>
    </nav>

    <main class="flex-grow max-w-6xl mx-auto px-4 py-8 w-full space-y-12">

        <!-- 1. HERO + RECHERCHE -->
        <section id="recherche" class="bg-white p-8 rounded-2xl shadow-md">
            <h1 class="text-3xl font-bold text-center text-gray-900 mb-2">Trouvez votre trajet facilement</h1>
            <p class="text-center text-gray-500 mb-6">Voyagez entre les villes du Maroc en toute simplicité avec CovoitGo.</p>

            <form id="searchForm" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville de départ</label>
                    <input type="text" id="searchDeparture" placeholder="Ex: Casablanca"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville d'arrivée</label>
                    <input type="text" id="searchArrival" placeholder="Ex: Rabat"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" id="searchDate"
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="flex-1 bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Rechercher
                    </button>
                    <button type="button" onclick="resetSearch()"
                        class="bg-gray-200 text-gray-700 font-semibold py-2 px-3 rounded-lg hover:bg-gray-300 transition">
                        ↺
                    </button>
                </div>
            </form>
        </section>

        <!-- 2. LISTE DES TRAJETS DISPONIBLES -->
        <section>
            <h2 class="text-2xl font-bold mb-6">Trajets disponibles</h2>
            <div id="tripsGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Les trajets s'affichent ici via JS -->
            </div>
        </section>

        <!-- 3. PUBLIER UN TRAJET (CONDUCTEUR) -->
        <section id="publier" class="bg-white p-6 rounded-2xl shadow-md">
            <h2 class="text-2xl font-bold mb-4">Publier un trajet</h2>
            <form id="publishForm" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville de départ</label>
                    <input type="text" id="pubDeparture" required placeholder="Casablanca"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville d'arrivée</label>
                    <input type="text" id="pubArrival" required placeholder="Marrakech"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" id="pubDate" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Heure</label>
                    <input type="time" id="pubTime" required
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Prix (DH)</label>
                    <input type="number" step="0.01" id="pubPrice" required placeholder="80"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Places disponibles</label>
                    <input type="number" id="pubSeats" min="1" required placeholder="3"
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div class="md:col-span-3">
                    <button type="submit"
                        class="bg-blue-600 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-blue-700 transition">
                        Publier le trajet
                    </button>
                </div>
            </form>
        </section>

        <!-- 4. MES TRAJETS PUBLIÉS (CONDUCTEUR) -->
        <section id="mes-trajets" class="bg-white p-6 rounded-2xl shadow-md overflow-x-auto">
            <h2 class="text-2xl font-bold mb-4">Mes trajets publiés</h2>
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b bg-gray-50 text-sm text-gray-600">
                        <th class="py-3 px-4">Trajet</th>
                        <th class="py-3 px-4">Date & Heure</th>
                        <th class="py-3 px-4">Prix</th>
                        <th class="py-3 px-4">Places</th>
                        <th class="py-3 px-4">Actions</th>
                    </tr>
                </thead>
                <tbody id="myTripsBody" class="text-sm">
                    <!-- Rempli via JS -->
                </tbody>
            </table>
        </section>

        <!-- 5. MES RÉSERVATIONS & RÉSERVATIONS REÇUES -->
        <section id="reservations" class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Passager -->
            <div class="bg-white p-6 rounded-2xl shadow-md overflow-x-auto">
                <h2 class="text-xl font-bold mb-4">Mes réservations (Passager)</h2>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600">
                            <th class="py-2 px-3">Trajet</th>
                            <th class="py-2 px-3">Places</th>
                            <th class="py-2 px-3">Statut</th>
                        </tr>
                    </thead>
                    <tbody id="myReservationsBody">
                        <!-- Rempli via JS -->
                    </tbody>
                </table>
            </div>

            <!-- Conducteur -->
            <div class="bg-white p-6 rounded-2xl shadow-md overflow-x-auto">
                <h2 class="text-xl font-bold mb-4">Réservations reçues (Conducteur)</h2>
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="border-b bg-gray-50 text-gray-600">
                            <th class="py-2 px-3">Passager</th>
                            <th class="py-2 px-3">Trajet</th>
                            <th class="py-2 px-3">Places</th>
                            <th class="py-2 px-3">Action</th>
                        </tr>
                    </thead>
                    <tbody id="receivedReservationsBody">
                        <!-- Rempli via JS -->
                    </tbody>
                </table>
            </div>
        </section>

    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 py-4 text-center text-sm text-gray-500 mt-10">
        &copy; 2026 CovoitGo - Tous droits réservés.
    </footer>

    <!-- MODAL CONNEXION -->
    <div id="loginModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 relative">
            <button onclick="closeModal('loginModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
            <h2 class="text-2xl font-bold text-center mb-6">Connexion</h2>
            <form id="loginForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="loginEmail" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="loginPassword" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-700 transition">
                    Se connecter
                </button>
            </form>
            <p class="text-center text-sm text-gray-600 mt-4">
                Pas encore de compte ?
                <button onclick="switchModal('loginModal', 'registerModal')" class="text-blue-600 hover:underline font-medium">S'inscrire</button>
            </p>
        </div>
    </div>

    <!-- MODAL INSCRIPTION -->
    <div id="registerModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6 relative">
            <button onclick="closeModal('registerModal')" class="absolute top-4 right-4 text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
            <h2 class="text-2xl font-bold text-center mb-6">Créer un compte</h2>
            <form id="registerForm" class="space-y-4" method="POST" action="regester.php">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                    <input type="text" id="regName" name="name" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="regEmail" name="email" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="text" id="regPhone" name="phone" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="regPassword" name="password" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-700 transition">
                    S'inscrire
                </button>
            </form>
            <p class="text-center text-sm text-gray-600 mt-4">
                Déjà un compte ?
                <button onclick="switchModal('registerModal', 'loginModal')" class="text-blue-600 hover:underline font-medium">Se connecter</button>
            </p>
        </div>
    </div>

    <!-- JavaScript (Pure Front-End Simulation) -->
    <script>
        // --- Données de test (en attendant MySQL/PHP) ---
        let currentUser = null;

        let myReservations = [
            { id: 1, trip: 'Casablanca → Rabat', seats: 1, status: 'pending' }
        ];

        let receivedReservations = [
            { id: 1, passenger: 'Salma', trip: 'Casablanca → Rabat', seats: 1, status: 'pending' }
        ];

        // --- Modals ---
        function openModal(id) {
            document.getElementById(id).classList.remove('hidden');
        }
        function closeModal(id) {
            document.getElementById(id).classList.add('hidden');
        }
        function switchModal(closeId, openId) {
            closeModal(closeId);
            openModal(openId);
        }

    </script>

</body>
</html>