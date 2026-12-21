<?php
require_once 'data.php';
require_once 'traitementajout.php';   // avant tout HTML, pour la redirection
require_once 'sidebar.php';
?>

<div class="ml-64 flex-1">
    <main class="max-w-xl mx-auto px-8 py-10">
        <h1 class="font-display text-3xl font-semibold text-ink-900 mb-6">Ajouter une Classe</h1>

        <form method="post" class="bg-white rounded-2xl shadow-sm p-6 space-y-4">
            <?php foreach (['libelle' => 'Libelle'] as $champ => $label): ?>
                <div>
                    <label class="block mb-1"><?= $label ?></label>
                    <input type="text" name="<?= $champ ?>" value="<?= htmlspecialchars($_POST[$champ] ?? '') ?>" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <span class="text-red-600 text-sm"><?= $errors[$champ] ?? '' ?></span>
                </div>
            <?php endforeach ?>

            <div>
                <label class="block mb-1">niveau</label>
                <select name="classe_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">Choisir un niveau</option>
                    <?php foreach ($_SESSION['niveaux'] as $niveau): ?>
                        <option value=""><?= htmlspecialchars($niveau['libelle']) ?></option>
                    <?php endforeach ?>
                </select>
                <span class="text-red-600 text-sm"><?= $errors['niveau_id'] ?? '' ?></span>
            </div>

              <div>
                <label class="block mb-1">Filieres</label>
                <select name="classe_id" class="w-full border border-gray-300 rounded-lg px-3 py-2">
                    <option value="">Choisir une Filiere</option>
                    <?php foreach ($_SESSION['filieres'] as $filiere): ?>
                        <option value="<?= $filiere['id'] ?>"><?= htmlspecialchars($filiere['libelle']) ?></option>
                    <?php endforeach ?>
                </select>
                <span class="text-red-600 text-sm"><?= $errors['filiere_id'] ?? '' ?></span>
            </div>

            <div class="flex justify-end gap-4">
                <a href="listeClasse.php" class="px-5 py-2">Annuler</a>
                <button type="submit" name="ajout" class="bg-forest text-white px-5 py-2 rounded-lg">Enregistrer</button>
            </div>
        </form>
    </main>
</div>
</body>
</html>