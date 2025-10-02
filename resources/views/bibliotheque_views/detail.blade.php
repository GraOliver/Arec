<!DOCTYPE html>
<html lang="fr" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails de l'Article</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <script>
        function toggleDarkMode() {
            document.documentElement.classList.toggle('dark');
            const modeIcon = document.getElementById('mode-icon');
            modeIcon.src = document.documentElement.classList.contains('dark') ? 'https://img.icons8.com/ios-glyphs/30/FFFFFF/moon-symbol.png' : 'https://img.icons8.com/ios-glyphs/30/000000/sun-symbol.png';
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 transition-colors duration-300">

    <!-- Bandeau fixe pour le logo et mode sombre -->
    <div class="bg-blue-600 p-4 shadow-md flex items-center justify-between text-white fixed w-full top-0 z-20">
        <div class="text-2xl font-bold">ARC</div>
        <img id="mode-icon" src="https://img.icons8.com/ios-glyphs/30/FFFFFF/sun-symbol.png" alt="Mode" class="cursor-pointer" onclick="toggleDarkMode()">
    </div>

    <!-- Contenu principal de la page de détails -->
    <main class="container mx-auto py-20 pt-36">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Colonne gauche : Informations de l'auteur -->
            <aside class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-4">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">À propos de l'Auteur</h2>
                <p class="text-gray-600 dark:text-gray-400">Jean Dupont</p>
                <p class="text-gray-500 dark:text-gray-300 text-sm">Email : jean.dupont@example.com</p>
                <p class="text-gray-600 dark:text-gray-400">Université XYZ</p>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-100 mt-6">Autres Publications</h3>
                <ul class="space-y-2">
                    <li><a href="#" class="text-blue-500 hover:underline">Titre d'un autre article</a></li>
                    <li><a href="#" class="text-blue-500 hover:underline">Titre d'un mémoire</a></li>
                    <li><a href="#" class="text-blue-500 hover:underline">Titre d'un livre</a></li>
                </ul>
            </aside>

            <!-- Colonne centrale : Contenu principal de l'article -->
            <section class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg">
                <!-- Bandeau avec bouton de téléchargement -->
                <div class="text-center mb-4">
                    <button class="px-4 py-2 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-600">Télécharger l'Article</button>
                </div>
                <!-- Lecteur PDF simulé -->
                <div class="bg-gray-100 dark:bg-gray-700 h-96 rounded-lg flex items-center justify-center">
                    <p class="text-gray-500 dark:text-gray-300">Lecteur PDF - Aperçu de l'article ici</p>
                </div>
            </section>

            <!-- Colonne droite : Suggestions de lecture -->
            <aside class="bg-white dark:bg-gray-800 p-6 rounded-lg shadow-lg space-y-4">
                <h2 class="text-xl font-semibold text-gray-800 dark:text-gray-100">Suggestions de Lecture</h2>
                <ul class="space-y-2">
                    <li><a href="#" class="text-blue-500 hover:underline">Livre en rapport avec le sujet</a></li>
                    <li><a href="#" class="text-blue-500 hover:underline">Article scientifique connexe</a></li>
                    <li><a href="#" class="text-blue-500 hover:underline">Thèse similaire</a></li>
                </ul>
            </aside>
        </div>
    </main>

    <!-- Pied de page -->
    <footer class="bg-gray-800 text-gray-100 p-10 mt-10">
        <div class="container mx-auto flex flex-col lg:flex-row lg:justify-between space-y-6 lg:space-y-0">
            <!-- Informations de contact -->
            <div>
                <h3 class="text-3xl font-bold text-blue-500">ARC</h3>
                <p class="mt-4">
                    Avenue de l'Onatra, Quartier Noki<br>
                    N° 24, Banza Ngungu<br>
                    Kongo Central, RD Congo<br>
                    Tél : +243 85 14 84 774
                </p>
            </div>
            <!-- Bureau et réseaux sociaux -->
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
