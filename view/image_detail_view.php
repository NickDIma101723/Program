<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details: <?= htmlspecialchars($object['naam']) ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fdf0d5] font-sans p-6">

<div class="max-w-4xl mx-auto">
    <a href="overzicht.php" class="inline-flex items-center text-[#c1121f] hover:text-[#8a0b14] font-bold mb-6 transition duration-150">
        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
        Terug naar overzicht
    </a>

    <div class="bg-white rounded-lg shadow-lg overflow-hidden border border-gray-200">
        <div class="bg-[#c1121f] text-white p-6">
            <h1 class="text-3xl font-bold"><?= htmlspecialchars($object['naam']) ?></h1>
            <p class="text-red-100 mt-1 uppercase tracking-wide text-sm"><?= htmlspecialchars($object['type']) ?></p>
        </div>
        
        <div class="p-6">
            <div class="flex justify-center mb-8 bg-[#fdf0d5] rounded p-4 border border-gray-100">
                <img src="kosmos/<?= htmlspecialchars($object['afbeelding']) ?>" alt="<?= htmlspecialchars($object['naam']) ?>" class="max-h-[600px] w-auto rounded shadow-sm">
            </div>
            
            <div class="prose max-w-none text-gray-700">
                <h3 class="text-xl font-semibold mb-2 text-gray-800 border-b pb-2">Beschrijving & Data</h3>
                <p class="leading-relaxed whitespace-pre-line"><?= nl2br(htmlspecialchars($object['omschrijving'])) ?></p>
            </div>
        </div>
    </div>
</div>

</body>
</html>