# Lab 2 — API REST Laravel du projet `tp-laravel`

Ce dossier documente l'ajout d'une **API REST JSON** au projet du Lab 1, sans modifier les
routes Web ni les vues Blade existantes.

## Architecture mise en place

```
Postman / client
   └─> Route (routes/api/produits.php)
         └─> Controller API (app/Http/Controllers/Api/ProduitController.php)
               ├─ Form Request (validation HTTP)
               ├─ DTO (transport des données validées)
               ├─ Service (app/Services/ProduitService.php)
               │     └─ Model Eloquent (app/Models/Produit.php) ──> MariaDB
               └─ API Resource (app/Http/Resources/ProduitResource.php) ──> JSON
```

| Composant | Rôle |
| --- | --- |
| Route | Associe méthode HTTP + URI à une action du Controller |
| Controller API | Coordonne la requête et la réponse HTTP |
| Form Request | Valide les données entrantes (422 si invalides) |
| DTO | Transporte des données typées et connues |
| Service | Contient le traitement métier (CRUD via Eloquent) |
| Model | Représente une ligne de la table `produits` |
| API Resource | Choisit les champs exposés dans la réponse JSON |

## Endpoints

| Méthode | URI | Action | Succès |
| --- | --- | --- | --- |
| GET | `/api/bonjour` | Test de communication | 200 |
| GET | `/api/produits` | Liste des produits | 200 |
| GET | `/api/produits/{id}` | Un produit | 200 / 404 |
| POST | `/api/produits` | Créer | 201 / 422 |
| PUT | `/api/produits/{id}` | Remplacer | 200 / 422 / 404 |
| PATCH | `/api/produits/{id}` | Modifier partiellement | 200 / 422 / 404 |
| DELETE | `/api/produits/{id}` | Supprimer | 204 / 404 |

## Lancer le projet

```powershell
# MariaDB doit être démarré (XAMPP)
php artisan serve
# puis, dans un second terminal
curl.exe -H "Accept: application/json" http://127.0.0.1:8000/api/produits
```

## Fichiers ajoutés

```
app/
  DTOs/Produit/CreateProduitDTO.php
  DTOs/Produit/UpdateProduitDTO.php
  Http/Controllers/Api/ProduitController.php
  Http/Requests/Produit/StoreProduitRequest.php
  Http/Requests/Produit/UpdateProduitRequest.php
  Http/Resources/ProduitResource.php
  Services/ProduitService.php
routes/
  api.php
  api/produits.php
postman/Lab2-Produits.postman_collection.json
tools/api-console.html   (console de test HTTP servie localement)
```

## Notes

- `php artisan install:api` a créé `routes/api.php` et installé Sanctum ; la migration Sanctum
  n'est pas nécessaire ici car l'authentification n'est pas utilisée.
- `findOrFail()` renvoie automatiquement un **404** JSON (header `Accept: application/json`).
- La validation renvoie un **422** avec le détail des erreurs.
