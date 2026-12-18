<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Calculatrice Laravel</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 flex items-center justify-center min-h-screen">

    <div class="bg-white p-8 rounded-xl shadow-lg text-center">

        <h1 class="text-2xl font-bold mb-6">
            Calcul de la somme
        </h1>

        <p class="text-lg">X = {{ $x }}</p>

        <p class="text-lg">Y = {{ $y }}</p>

        <p class="text-xl font-bold text-green-600 mt-4">
            Résultat : {{ $somme }}
        </p>

    </div>

</body>
</html>