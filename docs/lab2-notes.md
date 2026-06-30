# LAB 2 — Form Request + status codes + API Resource

## Objectif
Sécuriser la création d'un blueprint : validation en entrée (422), formatage en sortie (API Resource), status code 201.

## StoreBlueprintRequest

```php
public function rules(): array
{
    return [
        'name'               => ['required', 'string', 'max:255'],
        'tone'               => ['required', 'string', 'max:255'],
        'max_hashtags'       => ['sometimes', 'integer', 'min:0', 'max:10'],
        'max_characters'     => ['sometimes', 'integer', 'min:1', 'max:1000'],
        'regles_supplementaires' => ['sometimes', 'nullable', 'string'],
    ];
}
```

## BlueprintResource

Champs exposés explicitement — `user_id`, `password`, timestamps internes sont exclus.

```php
public function toArray(Request $request): array
{
    return [
        'id'                => $this->id,
        'name'              => $this->name,
        'tone'              => $this->tone,
        'max_hashtags'      => $this->max_hashtags,
        'max_characters'    => $this->max_characters,
        'regles_supplementaires' => $this->regles_supplementaires,
        'posts_count'       => $this->whenCounted('rawContents'),
        'created_at'        => $this->created_at->format('Y-m-d H:i:s'),
    ];
}
```

## Tests Postman

### `POST /api/blueprints` (valide) → `201 Created`

![POST valide 201](Lab02.stor.png)

La réponse ne contient **que** les champs définis dans `BlueprintResource`.

### `POST /api/blueprints` (invalide) → `422 Unprocessable Entity`

![POST invalide 422](Lab02error.png)

Les erreurs de validation sont renvoyées en JSON.

## Leçon : ce que `Model::all()` aurait exposé

Avec `return Blueprint::all()`, les champs internes suivants auraient fuité :

- `user_id` — expose la relation utilisateur
- `created_at` / `updated_at` — timestamps internes (bruts, non formatés)
- toute future colonne sensible ajoutée à la table

La **API Resource** bloque ces fuites en définissant une liste explicite et contrôlée des champs autorisés en sortie.
