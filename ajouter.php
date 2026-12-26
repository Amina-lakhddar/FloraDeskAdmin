<?php
session_start();
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/categories.php';
require_once __DIR__ . '/src/validation.php';
require_once __DIR__ . '/src/plantes.php';

$categories = getCategories($pdo);
$erreurs = [];

$nom = '';
$prix_vente = '';
$stock = '';
$seuil_alerte = '';
$id_categorie = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST["nom"] ?? '');
    $prix_vente = trim($_POST["prix_vente"] ?? '');
    $stock = trim($_POST["stock"] ?? '');
    $seuil_alerte = trim($_POST["seuil_alerte"] ?? '');
    $id_categorie = trim($_POST["id_categorie"] ?? '');

    $erreurs = valider(
        $nom,
        $prix_vente,
        $stock,
        $seuil_alerte,
        $id_categorie,
        $pdo
    );

    if (empty($erreurs)) {

        addPlante(
            $pdo,
            $nom,
            $prix_vente,
            $stock,
            $seuil_alerte,
            $id_categorie
        );

        $_SESSION["message"] = "La plante a été ajoutée avec succès.";

        header("Location: index.php");
        exit;
    }
}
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

        <!-- FORMULAIRE PLANTE -->
        
        <section id="formulaire-plante" class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">
            <h2 class="mb-6 text-xl font-bold text-green-900">
                Ajouter une plante
            </h2>

            <form action="ajouter.php" method="POST" class="grid gap-5 sm:grid-cols-2">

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
            <?php if (!empty($erreurs)): ?>

                <div>
                    <?php foreach ($erreurs as $erreur): ?>

                        <p>
                            <?= htmlspecialchars($erreur) ?>
                        </p>

                    <?php endforeach; ?>
                </div>

            <?php endif; ?>
        </section>

    </main>

     <!-- FOOTER -->
      <?php require_once __DIR__. '/includes/footer.php'; ?>

</body>

</html>