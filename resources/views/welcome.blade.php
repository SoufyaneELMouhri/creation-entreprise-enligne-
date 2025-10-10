<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
    <div class="bg-white shadow-lg rounded-xl w-full max-w-2xl p-8 text-center">

        <!-- Welcoming Message -->
        <h1 class="text-3xl font-bold text-blue-600 mb-6">Bienvenue sur notre plateforme!</h1>
        <p class="text-gray-600 mb-8">Choisissez une option pour commencer votre création.</p>

        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row justify-center gap-4">
            <a href="{{route('form1')}}" class="px-6 py-3 bg-blue-600 text-white rounded-lg shadow-md hover:bg-blue-700 transition">
                Créer avec support
            </a>
            <a href="{{route('form2')}}"
                class="px-6 py-3 bg-green-600 text-white rounded-lg shadow-md hover:bg-green-700 transition">
                Création son support
            </a>
        </div>

    </div>
</body>

</html>
