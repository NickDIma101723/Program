<!DOCTYPE html>
<html lang="nl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Overzicht Afbeeldingen</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#fdf0d5] min-h-screen">
    <div class="container mx-auto p-6">
        <div class="bg-white p-8 rounded-lg shadow-md">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-800">Overzicht Ruimte Objecten</h1>
                <a href="upload.php" class="bg-[#c1121f] text-white px-4 py-2 rounded-md hover:bg-[#8a0b14] transition">
                    + Nieuwe Upload
                </a>
            </div>

            <?php if (isset($_GET['success'])): ?>
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    Afbeelding is succesvol geüpload!
                </div>
            <?php endif; ?>

            <?php if (empty($ruimte_objecten)): ?>
                <p class="text-gray-600 text-center py-10">Nog geen ruimte objecten geüpload.</p>
            <?php else: ?>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
                    <?php foreach ($ruimte_objecten as $obj): ?>
                        
                        <div class="bg-[#fdf0d5] rounded-lg overflow-hidden shadow hover:shadow-lg transition cursor-pointer flex flex-col h-full border border-gray-100"
                             onclick='openModal(<?= json_encode($obj) ?>)'>
                            
                            <img src="kosmos_thumbnails/<?= htmlspecialchars($obj['afbeelding']) ?>" 
                                 alt="<?= htmlspecialchars($obj['naam']) ?>"
                                 class="w-full h-48 object-contain bg-white">
                            
                            <div class="p-4 flex-grow">
                                <h3 class="font-semibold text-gray-800 truncate"><?= htmlspecialchars($obj['naam']) ?></h3>
                                <p class="text-sm text-[#c1121f] font-bold uppercase"><?= htmlspecialchars($obj['type']) ?></p>
                            </div>
                        </div>

                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="detailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true" onclick="closeModal()"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left w-full">
                            <h3 class="text-2xl leading-6 font-medium text-gray-900 mb-2" id="modal-title"></h3>
                            <p class="text-sm text-[#c1121f] uppercase font-bold tracking-wide mb-4" id="modal-type"></p>
                            
                            <div class="flex flex-col md:flex-row gap-6">
                                <div class="flex-shrink-0 mx-auto md:mx-0">
                                    <img id="modal-image" src="" alt="" class="max-w-full rounded shadow-md max-h-[400px]">
                                </div>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500 whitespace-pre-line text-left" id="modal-description"></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-[#c1121f] sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm" onclick="closeModal()">
                        Sluiten
                    </button>
                    <a id="modal-full-link" href="#" class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-[#c1121f] text-base font-medium text-white hover:bg-[#8a0b14] focus:outline-none sm:ml-3 sm:w-auto sm:text-sm">
                        Bekijk volledig
                    </a>
                </div>
            </div>
        </div>
    </div>

    //
    <script>
        // Dit is voor de popup modal met details van het ruimte object
        function openModal(data) {
            document.getElementById('modal-title').textContent = data.naam;
            document.getElementById('modal-type').textContent = data.type;
            document.getElementById('modal-description').textContent = data.omschrijving;
            document.getElementById('modal-image').src = 'kosmos/' + data.afbeelding;
            document.getElementById('modal-image').alt = data.naam;
            document.getElementById('modal-full-link').href = 'image_detail.php?id=' + data.id;
            
            document.getElementById('detailModal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('detailModal').classList.add('hidden');
        }
        
        document.addEventListener('keydown', function(event) {
            if (event.key === "Escape") { closeModal(); }
        });
    </script>
</body>
</html>
