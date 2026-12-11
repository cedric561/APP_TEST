<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-gray-100 p-4">
    
    <form id="register-form" class="w-full max-w-md space-y-4 rounded-xl bg-white p-6 shadow">
        <h1 class="text-center text-2xl font-bold">Créer un compte</h1>

        <p id="message" role="alert" class="text-center text-sm"></p>

        <div>
            <label for="nom" class="block text-sm font-medium text-gray-700">Nom</label>
            <input id="nom" name="nom" type="text" autocomplete="family-name" maxlength="100" required
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-600 focus:outline-none">
            <p data-error="nom" class="mt-1 text-sm text-red-600"></p>
        </div>

        <div>
            <label for="prenom" class="block text-sm font-medium text-gray-700">Prénom</label>
            <input id="prenom" name="prenom" type="text" autocomplete="given-name" maxlength="100" required
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-600 focus:outline-none">
            <p data-error="prenom" class="mt-1 text-sm text-red-600"></p>
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" autocomplete="email" maxlength="255" required
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-600 focus:outline-none">
            <p data-error="email" class="mt-1 text-sm text-red-600"></p>
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-gray-700">Mot de passe</label>
            <input id="password" name="password" type="password" autocomplete="new-password" minlength="8" required
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-600 focus:outline-none">
            <p data-error="password" class="mt-1 text-sm text-red-600"></p>
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700">Confirmer le mot de passe</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" minlength="8" required
                   class="mt-1 w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-600 focus:outline-none">
            <p data-error="password_confirmation" class="mt-1 text-sm text-red-600"></p>
        </div>

        <button type="submit"
                class="w-full rounded-lg bg-blue-600 py-2 font-semibold text-white hover:bg-blue-700 disabled:opacity-50">
            S'inscrire
        </button>
    </form>
</body>
</html>
