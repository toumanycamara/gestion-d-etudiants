<?php require_once("data.php") ?>
<?php require_once("sidebar.php") ?>


    <!-- CONTENU -->
    <div class="ml-64 flex-1">
        <main class="max-w-7xl mx-auto px-8 py-10">

            <!-- HEADER -->
            <div class="flex items-start justify-between mb-8">
                <div>
                    <p class="uppercase tracking-[0.2em] text-xs text-brass-700 font-semibold mb-1">espace Filieres</p>
                    <h1 class="font-display text-4xl font-semibold text-ink-900">Filieres</h1>
                    <p class="text-ink-700/70 mt-2">Liste complète des filieres  enregistrés.</p>
                </div>
                <span class="text-sm text-ink-700/50 bg-white border border-ink-900/5 rounded-full px-4 py-2 shadow-sm"><?= count ($_SESSION['filieres'])." filieres" ?></span>
            </div>

                        <!-- FORMULAIRE D'AJOUT -->
            <div class="bg-white rounded-2xl shadow-sm border border-ink-900/5 p-6 mb-8">
                <h2 class="font-display text-lg font-semibold text-ink-900 mb-4">Ajouter une Filiere</h2>
               
                    <a href="ajoutFiliere.php">
                          <button type="submit" name="ajout"
                            class="bg-forest hover:bg-forest/90 text-paper font-medium text-sm px-5 py-2 rounded-lg transition shadow-sm">
                        + Ajouter
                    </button>
                    </a>
                  
                
            </div>


     
         <!-- Tableau de filieres -->
            <section class="mb-14">
                <div class="flex items-baseline justify-arround mb-5">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">filieres</h2>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-ink-900/5 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-ink-900/[0.03] text-left text-ink-700/60 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3 font-medium">Code</th>
                                <th class="px-6 py-3 font-medium">Libelle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-900/5">
                              <?php foreach ($_SESSION["filieres"] as $filiere): ?>
                               
        <tr class="hover:bg-ink-900/[0.02] transition">
            <td class="px-6 py-3 text-ink-700/50"><?= $filiere['code'] ?></td>
            <td class="px-6 py-3 text-ink-700/50"><?= $filiere['libelle'] ?></td>
        </tr>
        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </section>
        

        </main>
    </div>
</div>

</body>
</html>