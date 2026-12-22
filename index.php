<?php

require_once 'config.php';

?>;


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
            <form id="registerForm" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                    <input type="text" id="regName" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="regEmail" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="text" id="regPhone" required
                        class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" id="regPassword" required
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

        let trips = [
            { id: 1, departure: 'Casablanca', arrival: 'Rabat', driver: 'Ahmed', date: '2026-12-25', time: '09:00', price: 50, seats: 3 },
            { id: 2, departure: 'Marrakech', arrival: 'Agadir', driver: 'Youssef', date: '2026-12-26', time: '08:30', price: 120, seats: 2 },
            { id: 3, departure: 'Tanger', arrival: 'Tétouan', driver: 'Salma', date: '2026-12-27', time: '14:00', price: 40, seats: 4 },
            { id: 4, departure: 'Fès', arrival: 'Meknès', driver: 'Karim', date: '2026-12-28', time: '10:15', price: 35, seats: 3 }
        ];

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

        // --- Auth Simulation ---
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const name = document.getElementById('regName').value.trim();
            currentUser = { name };
            updateAuthUI();
            closeModal('registerModal');
            this.reset();
            alert('Compte créé avec succès ! Bienvenue ' + name);
        });

        document.getElementById('loginForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const email = document.getElementById('loginEmail').value.trim();
            const name = email.split('@')[0];
            currentUser = { name };
            updateAuthUI();
            closeModal('loginModal');
            this.reset();
            alert('Connexion réussie !');
        });

        function logoutUser() {
            currentUser = null;
            updateAuthUI();
            alert('Vous êtes déconnecté.');
        }

        function updateAuthUI() {
            const guest = document.getElementById('guestActions');
            const user = document.getElementById('userActions');
            const welcome = document.getElementById('welcomeUser');

            if (currentUser) {
                guest.classList.add('hidden');
                user.classList.remove('hidden');
                welcome.textContent = 'Bonjour, ' + currentUser.name;
            } else {
                guest.classList.remove('hidden');
                user.classList.add('hidden');
            }
        }

        // --- Affichage des trajets ---
        function renderTrips(list = trips) {
            const grid = document.getElementById('tripsGrid');
            if (list.length === 0) {
                grid.innerHTML = '<p class="col-span-full text-center text-gray-500">Aucun trajet trouvé.</p>';
                return;
            }
            grid.innerHTML = list.map(t => `
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                    <div>
                        <div class="flex justify-between items-start mb-3">
                            <h3 class="text-lg font-bold text-gray-900">${t.departure} → ${t.arrival}</h3>
                            <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">${t.price} DH</span>
                        </div>
                        <p class="text-sm text-gray-600 mb-1"><span class="font-medium">Conducteur :</span> ${t.driver}</p>
                        <p class="text-sm text-gray-600 mb-1"><span class="font-medium">Date :</span> ${t.date} à ${t.time}</p>
                        <p class="text-sm text-gray-600 mb-4"><span class="font-medium">Places restantes :</span> ${t.seats}</p>
                    </div>
                    <form onsubmit="reserveTrip(event, ${t.id})" class="flex gap-2">
                        <input type="number" id="seats-${t.id}" min="1" max="${t.seats}" value="1" ${t.seats === 0 ? 'disabled' : ''}
                            class="w-16 border border-gray-300 rounded-lg px-2 py-1.5 text-center text-sm">
                        <button type="submit" ${t.seats === 0 ? 'disabled' : ''}
                            class="flex-1 bg-gray-900 text-white py-2 rounded-lg hover:bg-gray-800 transition text-sm font-medium disabled:opacity-40">
                            ${t.seats === 0 ? 'Complet' : 'Réserver'}
                        </button>
                    </form>
                </div>
            `).join('');
        }

        function renderMyTrips() {
            const body = document.getElementById('myTripsBody');
            body.innerHTML = trips.map(t => `
                <tr class="border-b">
                    <td class="py-3 px-4 font-medium">${t.departure} → ${t.arrival}</td>
                    <td class="py-3 px-4">${t.date} à ${t.time}</td>
                    <td class="py-3 px-4">${t.price} DH</td>
                    <td class="py-3 px-4">${t.seats}</td>
                    <td class="py-3 px-4 space-x-3">
                        <button onclick="deleteTrip(${t.id})" class="text-red-600 hover:underline font-medium">Supprimer</button>
                    </td>
                </tr>
            `).join('');
        }

        function renderReservations() {
            const myBody = document.getElementById('myReservationsBody');
            myBody.innerHTML = myReservations.map(r => `
                <tr class="border-b">
                    <td class="py-2 px-3 font-medium">${r.trip}</td>
                    <td class="py-2 px-3">${r.seats}</td>
                    <td class="py-2 px-3">
                        <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs font-semibold">${r.status}</span>
                    </td>
                </tr>
            `).join('');

            const recBody = document.getElementById('receivedReservationsBody');
            recBody.innerHTML = receivedReservations.map(r => `
                <tr class="border-b">
                    <td class="py-2 px-3 font-medium">${r.passenger}</td>
                    <td class="py-2 px-3">${r.trip}</td>
                    <td class="py-2 px-3">${r.seats}</td>
                    <td class="py-2 px-3">
                        <select onchange="updateStatus(${r.id}, this.value)" class="border border-gray-300 rounded px-2 py-1 text-xs">
                            <option value="pending" ${r.status === 'pending' ? 'selected' : ''}>En attente</option>
                            <option value="confirmed" ${r.status === 'confirmed' ? 'selected' : ''}>Confirmée</option>
                            <option value="cancelled" ${r.status === 'cancelled' ? 'selected' : ''}>Annulée</option>
                        </select>
                    </td>
                </tr>
            `).join('');
        }

        // --- Actions ---
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const dep = document.getElementById('searchDeparture').value.toLowerCase().trim();
            const arr = document.getElementById('searchArrival').value.toLowerCase().trim();
            const date = document.getElementById('searchDate').value;

            const filtered = trips.filter(t =>
                (!dep || t.departure.toLowerCase().includes(dep)) &&
                (!arr || t.arrival.toLowerCase().includes(arr)) &&
                (!date || t.date === date)
            );
            renderTrips(filtered);
        });

        function resetSearch() {
            document.getElementById('searchForm').reset();
            renderTrips();
        }

        document.getElementById('publishForm').addEventListener('submit', function(e) {
            e.preventDefault();
            const newTrip = {
                id: Date.now(),
                departure: document.getElementById('pubDeparture').value.trim(),
                arrival: document.getElementById('pubArrival').value.trim(),
                driver: currentUser ? currentUser.name : 'Anonyme',
                date: document.getElementById('pubDate').value,
                time: document.getElementById('pubTime').value,
                price: parseFloat(document.getElementById('pubPrice').value),
                seats: parseInt(document.getElementById('pubSeats').value)
            };
            trips.unshift(newTrip);
            this.reset();
            renderTrips();
            renderMyTrips();
            alert('Trajet publié !');
        });

        function deleteTrip(id) {
            trips = trips.filter(t => t.id !== id);
            renderTrips();
            renderMyTrips();
        }

        function reserveTrip(e, tripId) {
            e.preventDefault();
            const seatsInput = parseInt(document.getElementById('seats-' + tripId).value);
            const trip = trips.find(t => t.id === tripId);
            if (!trip || seatsInput > trip.seats) return;

            trip.seats -= seatsInput;
            myReservations.unshift({
                id: Date.now(),
                trip: `${trip.departure} → ${trip.arrival}`,
                seats: seatsInput,
                status: 'pending'
            });
            renderTrips();
            renderMyTrips();
            renderReservations();
            alert(`Réservation envoyée pour ${trip.departure} → ${trip.arrival} (${seatsInput} place(s)).`);
        }

        function updateStatus(resId, newStatus) {
            const res = receivedReservations.find(r => r.id === resId);
            if (res) {
                res.status = newStatus;
                alert('Statut mis à jour : ' + newStatus);
            }
        }

       d // --- Initialisation ---
        renderTrips();
        renderMyTrips();
        renderReservations();
    </script>

</body>
</html>