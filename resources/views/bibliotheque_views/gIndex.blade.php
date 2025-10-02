<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque d'Articles</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        // Script pour basculer entre le mode clair et sombre
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            const modeIcon = document.getElementById('mode-icon');
            modeIcon.src = document.documentElement.classList.contains('dark') ? 'https://img.icons8.com/ios-glyphs/30/FFFFFF/moon-symbol.png' : 'https://img.icons8.com/ios-glyphs/30/000000/sun-symbol.png';
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-300">

    <!-- Premier bandeau fixé en haut -->
    <div class="bg-blue-600 p-4 shadow-md flex items-center justify-between text-white fixed w-full top-0 z-20">
        <!-- Logo ARC à gauche -->
        <div class="text-2xl font-bold">
            ARC
        </div>
        <!-- Options Langue et Connexion à droite -->
        <div class="flex items-center space-x-4">
            <!-- Menu déroulant pour la langue -->
            <select class="bg-blue-600 text-white focus:outline-none border-none">
                <option>FR</option>
                <option>GN</option>
            </select>
            <!-- Bouton Se connecter -->
            <button class="hover:underline">Se connecter</button>
        </div>
    </div>

    <!-- Deuxième bandeau fixe avec champ de recherche et icône de mode, sous le premier bandeau -->
    <div class="bg-gray-50 dark:bg-gray-700 p-4 shadow-md fixed w-full top-16 z-10">
        <div class="container mx-auto flex items-center justify-center lg:justify-between">
            <!-- Icône pour basculer entre mode clair et sombre -->
            <img id="mode-icon" src="https://img.icons8.com/ios-glyphs/30/000000/sun-symbol.png" alt="Mode" class="cursor-pointer mr-4 lg:mr-8" onclick="toggleDarkMode()">
            
            <!-- Champ de recherche dynamique -->
            <input type="text" placeholder="Rechercher..." class="w-full lg:w-1/2 p-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300 dark:bg-gray-800 dark:border-gray-600 dark:placeholder-gray-400">
        </div>
    </div>

    <!-- Filtrage et Résultats -->
    <main class="container mx-auto py-10 flex gap-10 pt-36">
        <!-- Section des Filtres -->
        <aside class="w-1/4 bg-white p-6 shadow-md rounded-lg">
            <h2 class="text-lg font-semibold text-gray-700">Filtres</h2>
            <form class="mt-4 space-y-4">
                <!-- Domaine -->
                <div>
                    <label class="text-gray-600">Domaine</label>
                    <select class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                        <option>Sciences de l'information</option>
                        <option>Littérature</option>
                        <option>Mathématiques</option>
                    </select>
                </div>

                <!-- Année -->
                <div>
                    <label class="text-gray-600">Année</label>
                    <input type="number" placeholder="Ex: 2023" class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                </div>

                <!-- Type de document -->
                <div>
                    <label class="text-gray-600">Type de document</label>
                    <select class="w-full mt-1 p-2 border rounded-lg focus:outline-none focus:ring focus:border-blue-300">
                        <option>Article</option>
                        <option>Mémoire</option>
                        <option>Thèse</option>
                    </select>
                </div>

                <!-- Bouton de filtrage -->
                <button type="submit" class="w-full bg-blue-500 text-white font-semibold py-2 rounded-lg hover:bg-blue-600">
                    Appliquer les filtres
                </button>
            </form>
        </aside>

        <!-- Section des Résultats -->
        <section class="w-3/4 space-y-6">
            <!-- Carte de document -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-800">Titre de l'Article</h3>
                <p class="text-gray-600 mt-2">Auteur : Jean Dupont</p>
                <p class="text-gray-500 text-sm mt-2">Publié le : 2023</p>
                <p class="text-gray-700 mt-4">
                    Un bref résumé de l'article ou du mémoire apparaît ici, permettant aux utilisateurs de comprendre le contenu avant de consulter...
                </p>
                <div class="mt-4 flex gap-2">
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Lire en ligne</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Télécharger</button>
                </div>
            </div>

            <!-- Exemple de carte additionnelle -->
            <div class="bg-white p-6 rounded-lg shadow-md">
                <h3 class="text-xl font-semibold text-gray-800">Titre de Mémoire</h3>
                <p class="text-gray-600 mt-2">Auteur : Marie Lefèvre</p>
                <p class="text-gray-500 text-sm mt-2">Publié le : 2022</p>
                <p class="text-gray-700 mt-4">
                    Résumé concis pour aider les utilisateurs à saisir l'essentiel du document avant de le lire ou le télécharger...
                </p>
                <div class="mt-4 flex gap-2">
                    <button class="px-4 py-2 bg-blue-500 text-white rounded-lg hover:bg-blue-600">Lire en ligne</button>
                    <button class="px-4 py-2 bg-gray-200 text-gray-800 rounded-lg hover:bg-gray-300">Télécharger</button>
                </div>
            </div>
        </section>
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-gray-100 p-10 mt-10">
        <div class="container mx-auto flex flex-col lg:flex-row lg:justify-between space-y-6 lg:space-y-0">
            <!-- Section de gauche avec l'adresse -->
            <div>
                <h3 class="text-3xl font-bold text-blue-500">ARC</h3>
                <p class="mt-4">
                    Avenue de l'Onatra, Quartier Noki<br>
                    N° 24, Banza Ngungu<br>
                    Kongo Central, RD Congo<br>
                    Tél : +243 85 14 84 774
                </p>
            </div>
            
            <!-- Section centrale avec espace icône et titre -->
            <div class="flex items-center justify-center lg:justify-start space-x-2">
                <!-- Espace icône centrale (ajouter icône si souhaité) -->
                <div class="w-8 h-8 bg-gray-600 rounded-full"></div>
                <p class="text-center">Bureau d'étude en charge</p>
            </div>

            <!-- Section de droite avec les icônes des réseaux sociaux -->
            <div class="flex space-x-4 justify-center lg:justify-end">
                <a href="#" class="text-blue-500 hover:text-blue-400" aria-label="Facebook">
                    <img src="https://img.icons8.com/ios-glyphs/30/4a90e2/facebook-new.png" alt="Facebook">
                </a>
                <a href="#" class="text-blue-500 hover:text-blue-400" aria-label="X (Twitter)">
                    <img src="https://img.icons8.com/ios-glyphs/30/4a90e2/x.png" alt="Twitter">
                </a>
                <a href="#" class="text-blue-500 hover:text-blue-400" aria-label="LinkedIn">
                    <img src="https://img.icons8.com/ios-glyphs/30/4a90e2/linkedin-circled.png" alt="LinkedIn">
                </a>
                <a href="#" class="text-blue-500 hover:text-blue-400" aria-label="Instagram">
                    <img src="https://img.icons8.com/ios-glyphs/30/4a90e2/instagram-new.png" alt="Instagram">
                </a>
            </div>
        </div>
    </footer>

</body>
</html>
