# API d'inscription

Date : 11/12/2026

## Endpoint

Le back-end doit fournir une route qui crée un compte et renvoie un token de connexion.

| Élément | Valeur |
| --- | --- |
| Méthode | `POST` |
| URL | `/api/register` |
| Adresse en local | `http://127.0.0.1:8000/api/register` |
| Authentification requise | Non |
| En-têtes | `Accept: application/json` et `Content-Type: application/json` |

## Champs du formulaire

Tous les champs sont obligatoires.

| Champ JSON | Libellé | Type |
| --- | --- | --- |
| `nom` | Nom | texte |
| `prenom` | Prénom | texte |
| `email` | Email | texte |
| `password` | Mot de passe | texte |
| `password_confirmation` | Confirmer le mot de passe | texte |

Règles de validation Laravel :

```php
[
    'nom'      => 'required|string|max:100',
    'prenom'   => 'required|string|max:100',
    'email'    => 'required|string|email|max:255|unique:users,email',
    'password' => 'required|string|min:8|confirmed',
]
```

La règle `confirmed` vérifie que `password_confirmation` est identique à `password`. Ce champ n'est pas enregistré dans la base.

## Requête et réponses

Exemple de requête envoyée par le front-end :

```json
{
  "nom": "Kouassi",
  "prenom": "Awa",
  "email": "awa.kouassi@example.com",
  "password": "MotDePasse123",
  "password_confirmation": "MotDePasse123"
}
```

### Succès : 201 Created

```json
{
  "message": "Inscription réussie",
  "user": {
    "id": 1,
    "nom": "Kouassi",
    "prenom": "Awa",
    "email": "awa.kouassi@example.com"
  },
  "token": "1|exempleDeToken"
}
```

La réponse ne contient jamais le mot de passe.

### Données invalides : 422 Unprocessable Content

```json
{
  "message": "Cet email est déjà utilisé.",
  "errors": {
    "email": ["Cet email est déjà utilisé."]
  }
}
```

### Erreur du serveur : 500

```json
{
  "message": "Server Error"
}
```

## Tâches du back-end

- [ ] Installer l'API et Sanctum avec `php artisan install:api`
- [ ] Ajouter le trait `HasApiTokens` au model `User`
- [ ] Dans la migration `users`, remplacer `name` par `nom` et `prenom`, et adapter la factory et le seeder
- [ ] Autoriser `nom`, `prenom`, `email` et `password` à l'enregistrement dans le model `User`
- [ ] Créer la route `POST /api/register` et son controller
- [ ] Valider les données avec les règles ci-dessus, avec des messages d'erreur en français
- [ ] Enregistrer le mot de passe haché, jamais en clair
- [ ] Limiter le nombre de tentatives avec le middleware `throttle`
- [ ] Configurer CORS si le front-end est sur une autre adresse

## Tâches du front-end

- [ ] Créer le formulaire avec les cinq champs
- [ ] Envoyer la requête en JSON et désactiver le bouton pendant l'envoi
- [ ] Afficher chaque message de `errors` sous le champ concerné
- [ ] Après un code 201, conserver le token et rediriger l'utilisateur
- [ ] Afficher un message général en cas d'erreur 500 ou de réseau
