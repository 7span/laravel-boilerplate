# Responses

## Purpose

Every endpoint returns the same JSON shapes, so the frontend handles all responses with the same code.

## Rules

### Response Shapes

1. Controllers use the `ApiResponser` trait (`app/Traits/ApiResponser.php`) and return through its methods, except for lists, which return `Resource::collection()` directly. Do not call `response()->json()` directly in a controller.
2. Use these shapes:

| Endpoint               | Controller returns                                     | JSON                                               |
| ---------------------- | ------------------------------------------------------ | -------------------------------------------------- |
| List                   | `TaskResource::collection($tasks)`                     | `{ "data": [...], "links": {...}, "meta": {...} }` |
| Detail                 | `$this->resource(new TaskResource($task))`             | `{ "data": { "id": 1, "title": "..." } }`          |
| Create                 | `$this->success($data, 201)`                           | `{ "message": "...", "task": { ... } }`            |
| Update, action         | `$this->success($data)`                                | `{ "message": "...", "task": { ... } }`            |
| Delete                 | `$this->success($data)`                                | `{ "message": "..." }`                             |
| Error without exception | `$this->error($data, $code)`                          | `{ "message": "...", "errors": {...} }`            |

3. A write service method builds `$data` line by line and returns it: `$data['message'] = __('message.entity.entityCreated', ['entity' => 'Task']);` then `$data['task'] = new TaskResource($this->resource($task->id));`. The payload key is the singular resource name in `snake_case` (`task`, `blog_post`), not `data`. Load the model again through `resource($id)` so `include`, `fields` and `media` apply. Delete returns only `message`.
4. In a controller, write `TaskResource::collection($tasks)` or `new TaskResource($task)`, never `toResourceCollection()` or `toResource()`.
   - **Why:** Scramble finds the model only through these calls (see [scramble.md](scramble.md)).
5. Inside a Resource, wrap relations and media with the related Resource class: `new UserResource($this->whenLoaded('user'))`. For media, see Media in [api-endpoint.md](api-endpoint.md).
   - **Why:** `whenLoaded()` and `whenLoadedMedia()` can return `MissingValue`.

### Status Codes

| Code  | Use                                     |
| ----- | --------------------------------------- |
| `201` | Create (`$this->success($data, 201)`)   |
| `400` | Business error (default of `CustomException`) |
| `404` | Missing record or route (`bootstrap/app.php` turns `ModelNotFoundException` into a `CustomException` with `404`) |

### Errors

1. Throw `CustomException` for business errors. Always pass a translated message and the status code, even for the default `400`:

    ```php
    throw new CustomException(__('message.entity.entityNotFound', ['entity' => 'Task']), 404);
    ```

2. Error responses have this shape (validation errors use the same shape, keyed by field):

    ```json
    {
        "message": "Task not found.",
        "errors": {
            "message": ["Task not found."]
        }
    }
    ```

### Messages

1. Keep response message keys in `lang/{locale}/message.php`.
2. Reuse the generic entity keys before adding a new one: `message.entity.entityCreated`, `entityUpdated`, `entityDeleted`, `entityNotFound`.
3. Add every new key to the language files of all configured locales. Always include the English string.

### Lists and Query Parameters

1. Return every list through `PaginationTrait::paginationAttribute()`. Do not call `->get()` on a list query yourself. `limit=-1` returns all rows on purpose: the client decides.
2. Build list and detail queries with the model's `getQB()`. It reads these query parameters:

| Parameter  | Example                                  | Effect                                  |
| ---------- | ---------------------------------------- | --------------------------------------- |
| `limit`    | `?limit=20`, `?limit=-1`                 | Page size (default `site.pagination_limit`); `-1` returns all rows |
| `page`     | `?page=2`                                | Page number                             |
| `filter`   | `?filter[status]=active`                 | Filters from the model's filter setup   |
| `sort`     | `?sort=-created_at`                      | Sort column; `-` for descending         |
| `fields`   | `?fields[tasks]=id,title`                | Select columns                          |
| `include`  | `?include=user`                          | Load relations from `$relationship`     |
| `appends`  | `?appends=display_status`                | Add appended attributes                 |
| `media`    | `?media=attachments`                     | Load media by tag (from the model's `$mediaTags`) |

Combined example: `GET /tasks?include=user&media=attachments&fields[tasks]=id,title,user_id&fields[user]=id,first_name&filter[status]=pending&sort=-created_at&limit=20`.
