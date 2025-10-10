<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form 1 - Créer avec support</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">

    <div class="bg-white shadow-lg rounded-xl w-full max-w-lg p-8">
        <h1 class="text-2xl font-bold text-blue-600 mb-6 text-center">Créer avec support</h1>

        <form id="form1" class="space-y-4" onsubmit="return validateForm()">

            <!-- Nom -->
            <div>
                <label for="nom" class="block text-gray-700 mb-1">Nom</label>
                <input type="text" id="nom" name="nom" required
                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Prénom -->
            <div>
                <label for="prenom" class="block text-gray-700 mb-1">Prénom</label>
                <input type="text" id="prenom" name="prenom" required
                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Email -->
            <div>
                <label for="email" class="block text-gray-700 mb-1">Email</label>
                <input type="email" id="email" name="email" required
                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Email Confirm -->
            <div>
                <label for="email_confirm" class="block text-gray-700 mb-1">Confirmer Email</label>
                <input type="email" id="email_confirm" name="email_confirm" required
                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Téléphone -->
            <div>
                <label for="telephone" class="block text-gray-700 mb-1">Téléphone</label>
                <input type="tel" id="telephone" name="telephone" required
                    class="w-full px-4 py-2 border rounded-lg shadow-sm focus:ring-2 focus:ring-blue-400 focus:outline-none">
            </div>

            <!-- Submit Button -->
            <button type="submit"
                class="w-full bg-blue-600 text-white py-3 rounded-lg shadow-md hover:bg-blue-700 transition">
                Soumettre
            </button>
        </form>
    </div>

    <!-- Simple Validation Script -->
    <script>
        function validateForm() {
            const email = document.getElementById('email').value;
            const emailConfirm = document.getElementById('email_confirm').value;
            if (email !== emailConfirm) {
                alert("Les emails ne correspondent pas !");
                return false;
            }
            return true;
        }
    </script>

</body>

</html>
