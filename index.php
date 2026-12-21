<?php
require_once 'data.php';
require_once 'traitementajout.php';
require_once 'sidebar.php';

$nbr = 0;

?>


    <!-- CONTENU -->
    <div class="ml-64 flex-1">
        <main class="max-w-7xl mx-auto px-8 py-10">

            <!-- HEADER -->
            <div class="mb-10">
                <p class="uppercase tracking-[0.2em] text-xs text-brass-700 font-semibold mb-1">Tableau de bord</p>
                <h1 class="font-display text-4xl font-semibold text-ink-900">Vue d'ensemble de l'etablissement</h1>
                <p class="text-ink-700/70 mt-2">L'essentiel du suivi des élèves, des classes et des enseignements, en un coup d'œil.</p>
            </div>

            <!-- STATS -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-12">
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-ink-900/5 p-6 pl-8 spine from-plum to-plum/60">
                    <p class="text-sm text-ink-700/60 font-medium mb-1">Etudiants</p>
                    <p class="font-display text-4xl font-semibold text-ink-900">
                         <?= count($_SESSION['etudiants']) ?>
                    </p>
                    <p class="text-xs text-ink-700/50 mt-2">etudiants enregistrés</p>
                </div>
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-ink-900/5 p-6 pl-8 spine from-forest to-forest/60">
                    <p class="text-sm text-ink-700/60 font-medium mb-1">Classes</p>
                    <p class="font-display text-4xl font-semibold text-ink-900">
                        
                
                    <?= count($_SESSION['classes']) ?>
                    
                

                    </p>
                    <p class="text-xs text-ink-700/50 mt-2">de classes disponibles</p>
                </div>
                <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-ink-900/5 p-6 pl-8 spine from-brass-600 to-brass-600/60">
                    <p class="text-sm text-ink-700/60 font-medium mb-1">filieres</p>
                    <p class="font-display text-4xl font-semibold text-ink-900">
                         <?= count ($_SESSION['filieres']) ?>
                    </p>
                    <p class="text-xs text-ink-700/50 mt-2">filieres crees</p>
                </div>
            

            <div class="relative overflow-hidden bg-white rounded-2xl shadow-sm border border-ink-900/5 p-6 pl-8 spine from-brass-600 to-brass-600/60">
                    <p class="text-sm text-ink-700/60 font-medium mb-1">Niveaux</p>
                    <p class="font-display text-4xl font-semibold text-ink-900">
                         <?=  count ($_SESSION['niveaux']) ?>
                    </p>
                    <p class="text-xs text-ink-700/50 mt-2">niveaux disponibles</p>
                </div>
            </div>

<!-- Tableau d'etudiants -->
            <section class="mb-14">
                <div class="flex items-baseline justify-arround mb-5">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">Etudiants</h2>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-ink-900/5 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-ink-900/[0.03] text-left text-ink-700/60 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3 font-medium">Matricule</th>
                                <th class="px-6 py-3 font-medium">Nom</th>
                                <th class="px-6 py-3 font-medium">Prenom</th>
                                <th class="px-6 py-3 font-medium">Classe</th>
                                <th class="px-6 py-3 font-medium">Email</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-900/5">
                              <?php foreach ($_SESSION["etudiants"] as $etudiant): ?>
                               
        <tr class="hover:bg-ink-900/[0.02] transition">
            <td class="px-6 py-3 text-ink-700/50">#<?= $etudiant['matricule'] ?></td>
            <td class="px-6 py-3 font-medium text-ink-900"><?= htmlspecialchars($etudiant['prenom']) ?></td>
            <td class="px-6 py-3 font-medium text-ink-900"><?= htmlspecialchars($etudiant['nom']) ?></td>
            <td class="px-6 py-3 text-ink-700/80"><?= htmlspecialchars(getClasseById($etudiant['classe_id'])) ?></td>
            <td class="px-6 py-3 font-medium text-ink-900"><?= htmlspecialchars($etudiant['email']) ?></td>
        </tr>
        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </section>



            <!-- Tableau de classe -->
            <section class="mb-14">
                <div class="flex items-baseline justify-arround mb-5">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">Classes</h2>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-ink-900/5 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-ink-900/[0.03] text-left text-ink-700/60 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3 font-medium">Libelle</th>
                                <th class="px-6 py-3 font-medium">filiere</th>
                                <th class="px-6 py-3 font-medium">niveau</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-900/5">
                              <?php foreach ($_SESSION["classes"] as $classe): ?>
                               
        <tr class="hover:bg-ink-900/[0.02] transition">
            <td class="px-6 py-3 text-ink-700/50"><?= $classe['libelle'] ?></td>
            <td class="px-6 py-3 text-ink-700/80"><?= htmlspecialchars(getfiliereById($classe['filiere_id'])) ?></td>
            <td class="px-6 py-3 text-ink-700/80"><?= htmlspecialchars(getniveauById($classe['niveau_id'])) ?></td>
        </tr>
        <?php endforeach ?>
                        </tbody>
                    </table>
                </div>
            </section>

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

 <!-- Tableau des niveaux -->
            <section class="mb-14">
                <div class="flex items-baseline justify-arround mb-5">
                    <h2 class="font-display text-2xl font-semibold text-ink-900">Niveaux</h2>
                </div>
                <div class="bg-white rounded-2xl shadow-sm border border-ink-900/5 overflow-hidden">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="bg-ink-900/[0.03] text-left text-ink-700/60 uppercase text-xs tracking-wider">
                                <th class="px-6 py-3 font-medium">Libelle</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-ink-900/5">
                              <?php foreach ($_SESSION["niveaux"] as $niveau): ?>
                               
        <tr class="hover:bg-ink-900/[0.02] transition">
            <td class="px-6 py-3 text-ink-700/50"><?= $niveau['libelle'] ?></td>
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