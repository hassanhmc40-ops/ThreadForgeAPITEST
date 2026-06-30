# LAB 1 — Routes API + Controller + réponse JSON

## Objectif
Reconstruire le squelette REST de la ressource `blueprints`.

## Routes déclarées (`routes/api.php`)

```php
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    Route::controller(BlueprintController::class)->prefix('/blueprints')->group(function() {
        Route::get('/', 'index');
        Route::post('/', 'store');
        Route::get('/{blueprint}', 'show');
        Route::put('/{blueprint}', 'update');
        Route::delete('/{blueprint}', 'destroy');
    });
});
```

## Controller — `BlueprintController` (généré avec `--api`)

Les méthodes `create` et `edit` (formulaires HTML) sont absentes — inutiles en API.

## Tests Postman

### `GET /api/blueprints` → `200 OK`

![GET /api/blueprints](lab01-01.png)

Réponse : tableau JSON des blueprints de l'utilisateur connecté.

### `GET /api/blueprints/{id}` → `200 OK`

![GET /api/blueprints/{id}](lab01-02.png)

Réponse : un seul blueprint.

## Code de réponse observé

| Endpoint | Status | Format |
|---|---|---|
| `GET /api/blueprints` | `200 OK` | JSON |
| `GET /api/blueprints/{id}` | `200 OK` | JSON |
