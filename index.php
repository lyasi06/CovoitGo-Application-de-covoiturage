<?php
session_start();
require_once 'config.php';

// Ila kan connecté, njibo les trajets men MySQL
$trips = [];
if (isset($_SESSION['user_id'])) {
    $sql = "SELECT trips.*, users.name AS driver_name 
            FROM trips 
            JOIN users ON trips.driver_id = users.id";
    $result = mysqli_query($connexion, $sql);
    $trips = mysqli_fetch_all($result, MYSQLI_ASSOC);
}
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

<?php if (!isset($_SESSION['user_id'])): ?>
    <!-- ========================================== -->
    <!-- 1. INTERFACE VISITEUR (LOGIN + INSCRIPTION) -->
    <!-- ========================================== -->
    <div class="flex-grow flex items-center justify-center p-4">
        <div class="bg-white rounded-2xl shadow-lg max-w-md w-full p-8">
            <h1 class="text-3xl font-bold text-center text-blue-600 mb-2">CovoitGo</h1>
            <p class="text-center text-gray-500 text-sm mb-6">Connectez-vous pour voir et réserver des trajets.</p>

            <!-- Message d'erreur / succès -->
            <?php if (isset($_GET['error'])): ?>
                <div class="bg-red-100 text-red-700 text-sm p-3 rounded-lg mb-4 text-center">
                    <?php
                        if ($_GET['error'] === 'invalid') echo "Email ou mot de passe incorrect.";
                        elseif ($_GET['error'] === 'email_exists') echo "Cet email est déjà utilisé.";
                        else echo "Veuillez vérifier vos informations.";
                    ?>
                </div>
            <?php endif; ?>

            <!-- Boutons Switch -->
            <div class="flex mb-6 bg-gray-100 p-1 rounded-lg">
                <button id="btnLogin" onclick="showTab('login')" class="flex-1 py-2 rounded-md text-sm font-semibold bg-white shadow text-blue-600">
                    Connexion
                </button>
                <button id="btnRegister" onclick="showTab('register')" class="flex-1 py-2 rounded-md text-sm font-semibold text-gray-600">
                    Inscription
                </button>
            </div>

            <!-- Formulaire Connexion -->
            <form id="loginForm" method="POST" action="login.php" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-700 transition">
                    Se connecter
                </button>
            </form>

            <!-- Formulaire Inscription -->
            <form id="registerForm" method="POST" action="regester.php" class="space-y-4 hidden">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nom complet</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Téléphone</label>
                    <input type="text" name="phone" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Mot de passe</label>
                    <input type="password" name="password" required class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                </div>
                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2.5 rounded-lg hover:bg-blue-700 transition">
                    S'inscrire
                </button>
            </form>
        </div>
    </div>

    <script>
        function showTab(tab) {
            const isLogin = tab === 'login';
            document.getElementById('loginForm').classList.toggle('hidden', !isLogin);
            document.getElementById('registerForm').classList.toggle('hidden', isLogin);
            document.getElementById('btnLogin').className = isLogin
                ? 'flex-1 py-2 rounded-md text-sm font-semibold bg-white shadow text-blue-600'
                : 'flex-1 py-2 rounded-md text-sm font-semibold text-gray-600';
            document.getElementById('btnRegister').className = !isLogin
                ? 'flex-1 py-2 rounded-md text-sm font-semibold bg-white shadow text-blue-600'
                : 'flex-1 py-2 rounded-md text-sm font-semibold text-gray-600';
        }
    </script>

<?php else: ?>
    <!-- ========================================== -->
    <!-- 2. INTERFACE UTILISATEUR CONNECTÉ          -->
    <!-- ========================================== -->
    <nav class="bg-white shadow-sm sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-4 py-4 flex flex-wrap justify-between items-center gap-4">
            <a href="#recherche" class="text-2xl font-bold text-blue-600">CovoitGo</a>
            <div class="flex flex-wrap items-center gap-4 text-sm font-medium">
                <a href="#recherche" class="text-gray-600 hover:text-blue-600">Trajets</a>
                <a href="#publier" class="text-gray-600 hover:text-blue-600">Publier un trajet</a>
                <a href="#mes-trajets" class="text-gray-600 hover:text-blue-600">Mes trajets</a>
                <a href="#reservations" class="text-gray-600 hover:text-blue-600">Réservations</a>
                <span class="text-gray-700 font-semibold">Bonjour, <?= htmlspecialchars($_SESSION['user_name']) ?></span>
                <a href="logout.php" class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                    Déconnexion
                </a>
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
                    <input type="text" name="departure" placeholder="Ex: Casablanca" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Ville d'arrivée</label>
                    <input type="text" name="arrival" placeholder="Ex: Rabat" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Date</label>
                    <input type="date" name="date" class="w-full border border-gray-300 rounded-lg px-4 py-2">
                </div>
                <div class="flex items-end">
                    <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-2 px-4 rounded-lg hover:bg-blue-700 transition">
                        Rechercher
                    </button>
                </div>
            </form>
        </section>

        <!-- 2. LISTE DES TRAJETS DISPONIBLES -->
        <section>
            <h2 class="text-2xl font-bold mb-6">Trajets disponibles</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <?php if (empty($trips)): ?>
                    <p class="col-span-full text-center text-gray-500">Aucun trajet disponible pour le moment.</p>
                <?php else: ?>
                    <?php foreach ($trips as $trip): ?>
                        <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex justify-between items-start mb-3">
                                    <h3 class="text-lg font-bold text-gray-900">
                                        <?= htmlspecialchars($trip['departure_city']) ?> → <?= htmlspecialchars($trip['arrival_city']) ?>
                                    </h3>
                                    <span class="bg-blue-100 text-blue-700 text-sm font-semibold px-3 py-1 rounded-full">
                                        <?= htmlspecialchars($trip['price']) ?> DH
                                    </span>
                                </div>
                                <p class="text-sm text-gray-600 mb-1"><strong>Conducteur :</strong> <?= htmlspecialchars($trip['driver_name']) ?></p>
                                <p class="text-sm text-gray-600 mb-1"><strong>Date :</strong> <?= htmlspecialchars($trip['departure_date']) ?> à <?= htmlspecialchars($trip['departure_time']) ?></p>
                                <p class="text-sm text-gray-600 mb-4"><strong>Places :</strong> <?= (int)$trip['available_seats'] ?></p>
                            </div>
                            <button class="w-full bg-gray-900 text-white py-2 rounded-lg hover:bg-gray-800 transition text-sm font-medium">
                                Réserver
                            </button>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </section>

        <!-- 3. PUBLIER UN TRAJET -->
        <section id="publier" class="bg-white p-6 rounded-2xl shadow-md">
            <h2 class="text-2xl font-bold mb-4">Publier un trajet</h2>
            <form method="POST" action="add_trip.php" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <input type="text" name="departure_city" required placeholder="Ville de départ" class="border border-gray-300 rounded-lg px-3 py-2">
                <input type="text" name="arrival_city" required placeholder="Ville d'arrivée" class="border border-gray-300 rounded-lg px-3 py-2">
                <input type="date" name="departure_date" required class="border border-gray-300 rounded-lg px-3 py-2">
                <input type="time" name="departure_time" required class="border border-gray-300 rounded-lg px-3 py-2">
                <input type="number" step="0.01" name="price" required placeholder="Prix (DH)" class="border border-gray-300 rounded-lg px-3 py-2">
                <input type="number" name="available_seats" min="1" required placeholder="Places disponibles" class="border border-gray-300 rounded-lg px-3 py-2">
                <div class="md:col-span-3">
                    <button type="submit" class="bg-blue-600 text-white font-semibold px-6 py-2.5 rounded-lg hover:bg-blue-700 transition">
                        Publier le trajet
                    </button>
                </div>
            </form>
        </section>

        <!-- 4. MES TRAJETS -->
        <section id="mes-trajets" class="bg-white p-6 rounded-2xl shadow-md">
            <h2 class="text-2xl font-bold mb-4">Mes trajets publiés</h2>
            <p class="text-gray-500 text-sm">À connecter avec MySQL (étape suivante).</p>
        </section>

        <!-- 5. RÉSERVATIONS -->
        <section id="reservations" class="bg-white p-6 rounded-2xl shadow-md">
            <h2 class="text-2xl font-bold mb-4">Mes réservations</h2>
            <p class="text-gray-500 text-sm">À connecter avec MySQL (étape suivante).</p>
        </section>

    </main>

    <footer class="bg-white border-t border-gray-200 py-4 text-center text-sm text-gray-500 mt-10">
        &copy; 2026 CovoitGo - Tous droits réservés.
    </footer>
<?php endif; ?>

</body>
</html>