<?php
session_start();

require_once __DIR__ . '/config.php';
require_once __DIR__ . '/src/plantes.php';
require_once __DIR__ . '/src/categories.php';
require_once __DIR__ . '/src/validation.php';

$categories = getCategories($pdo);

$erreurs = [];


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id = filter_var($_POST['id'] ?? '', FILTER_VALIDATE_INT);
} else {
    $id = filter_var($_GET['id'] ?? '', FILTER_VALIDATE_INT);
}

if ($id === false || $id === null || $id <= 0) {
    die("ID invalide.");
}


$plante = getPlanteById($pdo, $id);

if (!$plante) {
    die("Cette plante n'existe pas.");
}


$nom = $plante['nom'];
$prix_vente = $plante['prix_vente'];
$stock = $plante['stock'];
$seuil_alerte = $plante['seuil_alerte'];
$id_categorie = $plante['id_categorie'];


if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $nom = trim($_POST['nom'] ?? '');
    $prix_vente = trim($_POST['prix_vente'] ?? '');
    $stock = trim($_POST['stock'] ?? '');
    $seuil_alerte = trim($_POST['seuil_alerte'] ?? '');
    $id_categorie = trim($_POST['id_categorie'] ?? '');

    $erreurs = valider(
        $nom,
        $prix_vente,
        $stock,
        $seuil_alerte,
        $id_categorie,
        $pdo
    );
    if (empty($erreurs)) {

        updatePlante(
            $pdo,
            $id,
            $nom,
            $prix_vente,
            $stock,
            $seuil_alerte,
            $id_categorie
        );

        $_SESSION['message'] = "La plante a été modifiée avec succès.";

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
    <title>FloraDesk - Modifier une plante</title>
    <link rel="stylesheet" href="./src/output.css">
</head>

<body class="min-h-screen bg-stone-50 text-slate-800">

    <!-- HEADER -->
    <?php require_once __DIR__ . '/includes/header.php'; ?>

    <!-- MAIN -->
    <main class="mx-auto max-w-7xl px-4 pt-24 pb-8 sm:px-6 lg:px-8">

        <section class="mt-8 rounded-2xl border border-stone-200 bg-white p-6 shadow-sm">

            <h2 class="mb-6 text-xl font-bold text-green-900">
                Modifier la plante <?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>
            </h2>

            <!-- FORMULAIRE -->
            <form action="modifier.php" method="POST" class="grid gap-5 sm:grid-cols-2">

                <!-- ID caché -->
                <input type="hidden" name="id" value="<?= $id ?>">

                <div>
                    <label for="nom" class="mb-2 block text-sm font-medium text-stone-700">
                        Nom
                    </label>

                    <input
                        type="text"
                        id="nom"
                        name="nom"
                        value="<?= htmlspecialchars($nom, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
                </div>

                <div>
                    <label for="prix_vente" class="mb-2 block text-sm font-medium text-stone-700">
                        Prix de vente (DH)
                    </label>

                    <input
                        type="number"
                        id="prix_vente"
                        name="prix_vente"
                        step="0.01"
                        min="0.01"
                        value="<?= htmlspecialchars((string)$prix_vente, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
                </div>

                <div>
                    <label for="stock" class="mb-2 block text-sm font-medium text-stone-700">
                        Stock
                    </label>

                    <input
                        type="number"
                        id="stock"
                        name="stock"
                        min="0"
                        value="<?= htmlspecialchars((string)$stock, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
                </div>

                <div>
                    <label for="seuil_alerte" class="mb-2 block text-sm font-medium text-stone-700">
                        Seuil d'alerte
                    </label>

                    <input
                        type="number"
                        id="seuil_alerte"
                        name="seuil_alerte"
                        min="0"
                        value="<?= htmlspecialchars((string)$seuil_alerte, ENT_QUOTES, 'UTF-8') ?>"
                        required
                        class="w-full rounded-lg border border-stone-300 px-4 py-3 outline-none focus:border-green-700">
                </div>

                <div class="sm:col-span-2">
                    <label for="id_categorie" class="mb-2 block text-sm font-medium text-stone-700">
                        Catégorie
                    </label>

                    <select
                        id="id_categorie"
                        name="id_categorie"
                        required
                        class="w-full rounded-lg border border-stone-300 bg-white px-4 py-3 outline-none focus:border-green-700">

                        <?php foreach ($categories as $categorie): ?>

                            <option
                                value="<?= $categorie['id_categorie'] ?>"
                                <?= ($categorie['id_categorie'] == $id_categorie) ? 'selected' : '' ?>>

                                <?= htmlspecialchars($categorie['nom'], ENT_QUOTES, 'UTF-8') ?>

                            </option>

                        <?php endforeach; ?>

                    </select>
                </div>

                <div class="flex flex-wrap gap-3 sm:col-span-2">

                    <button
                        type="submit"
                        class="rounded-lg bg-green-900 px-6 py-3 font-medium text-white transition hover:bg-green-800">
                        Modifier la plante
                    </button>

                    <a
                        href="index.php"
                        class="rounded-lg border border-stone-300 px-6 py-3 font-medium text-stone-700 transition hover:bg-stone-100">
                        Annuler
                    </a>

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
    <?php require_once __DIR__ . '/includes/footer.php'; ?>

</body>
</html>
