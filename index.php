<?php
require_once __DIR__. '/config.php';
require_once __DIR__. '/src/plantes.php';
require_once __DIR__. '/src/categories.php';

$plantes=getPlantes($pdo);
$categories = getCategories($pdo);
?>
<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="FloraDesk - Gestion de l'inventaire d'une pépinière">
    <title>FloraDesk - Inventaire</title>
    <link rel="stylesheet" href="./src/output.css">
    <!-- <link rel="stylesheet" href="./src/input.css"> -->
</head>

<body class="min-h-screen bg-stone-50 text-slate-800">

     <!-- HEADER -->
      <?php require_once __DIR__. '/includes/header.php';?>
    <!-- MAIN -->
    <main id="accueil" class="mx-auto max-w-7xl px-4 pt-24 pb-8 sm:px-6 lg:px-8">

        <!-- DASHBOARD -->
        <section id="tableau-de-bord" aria-labelledby="titre-page" class="mb-8">

            <p class="mb-2 text-sm font-semibold text-green-700">
                Gestion de votre pépinière
            </p>

            <h1 id="titre-page" class="text-3xl font-bold text-slate-900 sm:text-4xl">
                Tableau de bord
            </h1>

            <p class="mt-2 text-slate-600">
                Suivez les indicateurs clés et gérez votre inventaire de plantes.
            </p>

        </section>


        <!-- KPIs -->
        <section aria-label="Indicateurs clés du stock" class="mb-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-medium text-slate-500">
                    Nombre de références
                </h2>

                <p id="kpi-references" class="mt-3 text-3xl font-bold text-green-800">
                    --
                </p>
            </article>


            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm">
                <h2 class="text-sm font-medium text-slate-500">
                    Quantité totale en stock
                </h2>

                <p id="kpi-quantite" class="mt-3 text-3xl font-bold text-green-800">
                    --
                </p>
            </article>


            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
                <h2 class="text-sm font-medium text-slate-500">
                    Valeur financière du stock
                </h2>

                <p id="kpi-valeur" class="mt-3 text-3xl font-bold text-green-800">
                    -- DH
                </p>
            </article>



            <article class="rounded-2xl border border-stone-200 bg-white p-5 shadow-sm sm:col-span-2 lg:col-span-1">
                <h2 class="text-sm font-medium text-slate-500">
                    Nombre des plantes
                </h2>

                <p id="NombrePlantes" class="mt-3 text-3xl font-bold text-green-800">
                    
                </p>
            </article>

        </section>


        <!-- METEO -->
        <section aria-labelledby="titre-meteo" class="mb-10 rounded-2xl bg-green-900 p-6 text-white shadow-sm sm:p-8">

            <div class="grid gap-6 md:grid-cols-2 md:items-center">

                <div>
                    <h2 id="titre-meteo" class="text-2xl font-bold">
                        Météo de la pépinière
                    </h2>

                    <p class="mt-2 text-sm text-green-100">
                        Choisissez une ville pour consulter les conditions météo.
                    </p>

                    <form id="meteo-form" class="mt-5 flex flex-col gap-3 sm:flex-row">

                        <div class="flex-1">
                            <label for="ville-meteo" class="mb-1 block text-sm font-medium text-green-50">
                                Ville
                            </label>

                            <input id="ville-meteo" name="ville" type="text" placeholder="Ex. : Safi"
                                autocomplete="address-level2"
                                class="min-h-11 w-full rounded-lg border border-white bg-white px-3 text-slate-900 outline-none focus:ring-4 focus:ring-green-300"
                                aria-describedby="meteo-message">
                        </div>

                        <button type="submit"
                            class="min-h-11 self-end rounded-lg bg-lime-300 px-5 py-2.5 font-semibold text-green-950 hover:bg-lime-200 focus:outline-none focus:ring-4 focus:ring-white">
                            Consulter
                        </button>

                    </form>
                </div>


                <div class="rounded-xl border border-green-700 bg-green-800 p-5" aria-live="polite">

                    <p id="meteo-ville" class="font-semibold">
                        Météo actuelle
                    </p>

                    <p id="meteo-temperature" class="mt-2 text-4xl font-bold">
                        -- °C
                    </p>

                    <div class="mt-4 grid grid-cols-2 gap-3 text-sm text-green-100">

                        <p>
                            Vent :
                            <span id="meteo-vent" class="font-semibold text-white">
                                -- km/h
                            </span>
                        </p>

                        <p>
                            Précipitations :
                            <span id="meteo-pluie" class="font-semibold text-white">
                                -- mm
                            </span>
                        </p>

                    </div>

                    <p id="meteo-conseil" class="mt-4 text-sm text-green-100">
                        Conseil d'entretien : --
                    </p>

                    <p id="meteo-message" class="mt-2 text-sm text-green-100" role="status">
                    </p>

                </div>

            </div>
        </section>


        <!-- INVENTAIRE -->
        <section id="inventaire" aria-labelledby="titre-inventaire" class="mb-10">

            <div class="mb-5">

                <h2 id="titre-inventaire" class="text-2xl font-bold text-slate-900">
                    Inventaire des plantes
                </h2>

                <p class="mt-1 text-sm text-slate-600">
                    Recherchez, filtrez et triez les plantes de votre pépinière.
                </p>

            </div>


            <!-- SEARCH / FILTER / SORT -->
            <div class="mb-5 grid gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-sm md:grid-cols-3">

                <div>
                    <label for="recherche-plante" class="mb-1.5 block text-sm font-medium">
                        Rechercher une plante
                    </label>

                    <input id="recherche-plante" name="recherche" type="search" placeholder="Nom commun ou scientifique"
                        class="min-h-11 w-full rounded-lg border border-stone-300 px-3 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100">
                </div>


                <div>
                    <label for="filtre-categorie" class="mb-1.5 block text-sm font-medium">
                        Filtrer par catégorie
                    </label>

                    <select id="filtre-categorie" name="categorie"
                        class="min-h-11 w-full rounded-lg border border-stone-300 bg-white px-3 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100">
                        <option value="toutes">Toutes les catégories</option>
                        <option value="Plante d'intérieur">Plante d'intérieur</option>
                        <option value="aromatique">Aromatique</option>
                        <option value="fruitier">Arbre fruitier</option>
                        <option value="succulente">Succulente</option>
                    </select>
                </div>


                <div>
                    <label for="tri-plantes" class="mb-1.5 block text-sm font-medium">
                        Trier par
                    </label>

                    <select id="tri-plantes" name="tri"
                        class="min-h-11 w-full rounded-lg border border-stone-300 bg-white px-3 outline-none focus:border-green-700 focus:ring-2 focus:ring-green-100">
                        <option value="">Trier par</option>
                        <option value="nom-asc">Nom (A-Z)</option>
                        <option value="nom-desc">Nom (Z-A)</option>
                        <option value="prix-asc">Prix croissant</option>
                        <option value="prix-desc">Prix décroissant</option>
                        <option value="quantite-asc">Quantité croissante</option>
                        <option value="quantite-desc">Quantité décroissante</option>
                    </select>
                </div>

            </div>


            <!-- STOCK CRITIQUE -->
            <div class="mb-4 flex flex-wrap items-center justify-between gap-3">

                <p id="inventaire-message" class="text-sm text-slate-600" role="status" aria-live="polite">
                    Inventaire des plantes
                </p>

                <p class="rounded-full bg-red-50 px-3 py-1.5 text-xs font-semibold text-red-700">
                    Stock critique : quantité ≤ 5
                </p>

            </div>


            <!-- PLANTS LIST -->
            
<div class="overflow-x-auto rounded-xl border border-stone-200 bg-white shadow-sm">

    <table class="w-full text-left text-sm">
        <thead class="bg-green-900 text-white">
            <tr>
                <th class="p-4">Nom</th>
                <th class="p-4">Catégorie</th>
                <th class="p-4">Prix (DH)</th>
                <th class="p-4">Stock</th>
                <th class="p-4">Seuil d'alerte</th>
            </tr>
        </thead>

        <tbody>
            <?php foreach ($plantes as $plante): ?>

                <tr class="border-b border-stone-200 <?= $plante['stock'] <= $plante['seuil_alerte'] ? 'bg-red-50 text-red-700' : '' ?>">

                    <td class="p-4">
                        <?= htmlspecialchars($plante['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($plante['nom_categorie'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($plante['prix_vente'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($plante['stock'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                    <td class="p-4">
                        <?= htmlspecialchars($plante['seuil_alerte'], ENT_QUOTES, 'UTF-8') ?>
                    </td>

                </tr>

            <?php endforeach; ?>
        </tbody>
    </table>

</div>



            <div id="pagination" class="flex justify-center gap-4 mt-6">

                <button id="previous" class="px-4 py-2 bg-green-700 text-white rounded-lg">
                    Previous
                </button>

                <button id="next" class="px-4 py-2 bg-green-700 text-white rounded-lg">
                    Next
                </button>

            </div>
        </section>


        <!-- FORMULAIRE PLANTE -->
        
<section id="formulaire-plante" class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
    <h2 class="mb-6 text-xl font-bold text-green-900">
        Ajouter une plante
    </h2>

    <form action="" method="POST" class="grid gap-5 sm:grid-cols-2">

        <div>
            <label for="nom" class="mb-2 block text-sm font-medium text-stone-700">
                Nom
            </label>
            <input type="text" id="nom" name="nom" required
                class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
        </div>

        <div>
            <label for="prix_vente" class="mb-2 block text-sm font-medium text-stone-700">
                Prix de vente (DH)
            </label>
            <input type="number" id="prix_vente" name="prix_vente" step="0.01" min="0.01" required
                class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
        </div>

        <div>
            <label for="stock" class="mb-2 block text-sm font-medium text-stone-700">
                Stock
            </label>
            <input type="number" id="stock" name="stock" min="0" required
                class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
        </div>

        <div>
            <label for="seuil_alerte" class="mb-2 block text-sm font-medium text-stone-700">
                Seuil d'alerte
            </label>
            <input type="number" id="seuil_alerte" name="seuil_alerte" min="0" required
                class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
        </div>

        <div class="sm:col-span-2">
            <label for="id_categorie" class="mb-2 block text-sm font-medium text-stone-700">
                Catégorie
            </label>

            <select id="id_categorie" name="id_categorie" required
                class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 outline-none focus:border-green-700">

                <option value="">Choisir une catégorie</option>

                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= $categorie['id_categorie'] ?>">
                        <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>
                    </option>
                <?php endforeach; ?>

            </select>
        </div>

        <div class="sm:col-span-2">
            <button type="submit" name="ajouter"
                class="rounded-lg bg-green-900 px-6 py-3 font-medium text-white transition hover:bg-green-800">
                Ajouter la plante
            </button>
        </div>

    </form>
</section>

    </main>

     <!-- FOOTER -->
      <?php require_once __DIR__. '/includes/footer.php'; ?>

</body>

</html>