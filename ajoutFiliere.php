<?php
require_once 'data.php';
require_once 'traitementajout.php';   
require_once 'sidebar.php';
?>

<div class="ml-64 flex-1">
    <main class="max-w-xl mx-auto px-8 py-10">
        <h1 class="font-display text-3xl font-semibold text-ink-900 mb-6">Ajouter une filiere</h1>

        <form method="post" class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
            <?php foreach (['code' => 'Code', 'libelle' => 'libelle'] as $champ => $label): ?>
                <div>
                    <label class="block mb-1"><?= $label ?></label>
                    <input type="text" name="<?= $champ ?>" value="<?= htmlspecialchars($_POST[$champ] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <span class="text-red-600 text-sm"><?= $errors[$champ] ?? '' ?></span>
                </div>
            <?php endforeach ?>

           

            <div class="flex justify-end gap-4">
                <a href="listeFiliere.php" class="px-5 py-2">Annuler</a>
                <button type="submit" name="ajout" class="bg-forest text-white px-5 py-2 rounded-lg">Enregistrer</button>
            </div>
        </form>
    </main>
</div>
</body>
</html>