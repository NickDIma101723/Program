<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Ruimte Object</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fdf0d5] min-h-screen">
    <div class="container mx-auto p-6">
        <div class="bg-white p-8 rounded-lg shadow-md max-w-lg mx-auto mt-10">
            <h1 class="text-3xl font-bold text-gray-800 text-center mb-6">Upload Ruimte Object</h1>

            <?php
            //   Dit is gebruikt om de erros te tonen van het upload_verwerk.php bestand
            if (session_status() == PHP_SESSION_NONE) {
                session_start();
            }
            if (isset($_SESSION['error'])): ?>
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <?= htmlspecialchars($_SESSION['error']) ?>
                </div>
                <?php unset($_SESSION['error']); ?>
            <?php endif; ?>

            <form action="upload_verwerk.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <div>
                    <label for="naam" class="block text-sm font-medium text-gray-700 mb-1">Naam van het ruimte object:</label>
                    <input type="text" id="naam" name="naam" required
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c1121f]">
                </div>

                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700 mb-1">Type object:</label>
                    <select name="type" id="type" required
                            class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c1121f] bg-white">
                        <option value="">Kies een type...</option>
                        <option value="Planeet">Planeet</option>
                        <option value="Maan">Maan</option>
                        <option value="Komeet">Komeet</option>
                    </select>
                </div>

                <div>
                    <label for="omschrijving" class="block text-sm font-medium text-gray-700 mb-1">Korte omschrijving (grootte, kleur, afstand):</label>
                    <textarea name="omschrijving" id="omschrijving" rows="4" required
                              class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c1121f]"></textarea>
                </div>

                <div>
                    <label for="afbeelding" class="block text-sm font-medium text-gray-700 mb-1">Selecteer afbeelding:</label>
                    <input type="file" id="afbeelding" name="afbeelding" required accept="image/*"
                           class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-[#c1121f] file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-[#fdf0d5] file:text-[#c1121f] hover:file:bg-[#e6d0a0]">
                </div>

                <div class="pt-4">
                    <button type="submit"
                            class="w-full bg-[#c1121f] text-white px-6 py-2 rounded-md hover:bg-[#8a0b14] transition">
                        Uploaden
                    </button>
                </div>
            </form>

            <div class="mt-6 text-center">
                <a href="overzicht.php" class="text-[#c1121f] hover:underline">Bekijk alle ruimte objecten</a>
            </div>
        </div>
    </div>
</body>
</html>
