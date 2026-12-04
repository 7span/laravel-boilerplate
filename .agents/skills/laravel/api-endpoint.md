# API Endpoint

## Purpose

Every endpoint has the same layers, so a reader always knows where to find the validation, the business logic and the output.

## Structure

Class and file names follow the Classes table in [naming.md](naming.md).

```
app/Http/Controllers/Api/V1/         # app controllers
app/Http/Controllers/Api/V1/Admin/   # admin controllers
app/Http/Requests/{Resource}/
app/Http/Resources/{Resource}/       # one Resource class; lists use Resource::collection()
app/Services/
app/Models/
app/Enums/
database/migrations/
database/factories/
```

## Rules

### Routes

1. Put app routes in `routes/api-v1.php` and admin routes in `routes/admin-v1.php`. Do not create one route file per resource.
   - **Why:** `bootstrap/app.php` loads these two files with the `api/v1` and `api/v1/admin` prefixes.
2. Protect authenticated routes with the `auth:api` guard (Passport) and the `notification-read` middleware. Admin routes also use `role:admin`.
3. Register a non-CRUD action as a sub-resource with a single-action controller: `POST /tasks/{task}/change-status`, not `POST /change-task-status/{task}`.
4. Group several routes of one controller with `Route::controller(TaskController::class)->group(...)`. Use tuple notation for a single route: `[TaskController::class, 'index']`.
5. Give every route a name (see Routes in [naming.md](naming.md)). Admin route names get the `admin.` prefix from `bootstrap/app.php`.

### Controllers

1. No Eloquent queries or business rules in a controller. Validate with a FormRequest, call exactly one service method, return the response.

    ```php
    // Bad: validation, query and response shape in the controller
    public function store(Request $request)
    {
        $request->validate(['title' => 'required']);
        $task = Task::create($request->all());

        return response()->json($task);
    }

    // Good
    /**
     * Create a task.
     *
     * @response array{message: string, task: TaskResource}
     */
    public function store(UpsertRequest $request): JsonResponse
    {
        $data = $this->taskService->store($request->validated());

        return $this->success($data, 201);
    }
    ```

2. Use `index()` and `show()` for `apiResource` lists and details. In a non-resource controller, name a list with a plural noun (`vendors()`) and a detail with a singular noun (`vendor()`). Do not write `getVendors()`, `vendorsList()` or `listAllVendors()`.
3. Put each non-CRUD action in its own single-action (`__invoke`) controller.
4. Declare the injected service as `private readonly`.

### Route Model Binding

1. Read endpoints (`show`, detail methods) take the ID and call the service `resource($id)`.
   - **Why:** the service loads the model through `getQB()`, so `include`, `fields`, `appends` and `media` apply. Route model binding skips them.
2. Write actions on one model (`update`, `destroy` and single-action controllers such as `TaskStatusController`) use implicit route model binding and pass the model to the service. The route parameter is the singular resource name (`{task}`), so a FormRequest can read it with `$this->route('task')`.

### Services

1. Put business logic in `app/Services/{Resource}Service.php`.
2. Create the model object in the constructor (`$this->taskObj = new Task;`) and query through it.
3. Name list methods `collection()` and detail methods `resource(int $id)`. Do not write `thingsPaginated()`, `listThings()` or `getAllThings()`.
4. Write separate `store(array $inputs)` and `update(Task $task, array $inputs)` methods. Do not write an `upsert()` service method. Move the steps that both use (fill, save, media sync) into a private helper.
5. Wrap a write that changes more than one table (the model and its media or relations) in `DB::transaction()`.
6. Write methods return the payload that [responses.md](responses.md) defines for writes.
7. Business errors: see Errors in [responses.md](responses.md).

### FormRequests

1. Use a FormRequest for every endpoint that takes input. Do not call `$request->validate()` in a controller.
2. When create and update have the same rules, use one `UpsertRequest`. Write separate `StoreRequest` and `UpdateRequest` only when the rules differ.
3. A list endpoint takes no FormRequest.
   - **Why:** `getQB()` reads `filter`, `sort`, `include` and `fields`, and rejects unknown names.
4. Validate enum fields with `Rule::enum(TaskStatus::class)`, never with an `in:` list.
5. Name custom validation rules in `snake_case` (`organisation_type`).

### Authorization

1. Use Spatie permissions (guard `api`), named as in Permissions in [naming.md](naming.md). Seed them in `PermissionSeeder` (create it when the project has none) and assign them to the roles from `config('site.roles')`.
2. Check the permission in the FormRequest `authorize()`: `return $this->user()?->can('tasks.create') ?? false;`. An `UpsertRequest` picks the permission from the route: `$this->route('task') === null ? 'tasks.create' : 'tasks.update'`.
3. For an endpoint without a FormRequest, call `Gate::authorize('tasks.delete')` at the top of the controller method.
4. Do not call `$this->authorize()`.
   - **Why:** the base `Controller` does not use the `AuthorizesRequests` trait.
5. For a resource with an owner, also check ownership with a policy on the model: `Gate::authorize('update', $task)`. A permission alone is not enough.

### Models

1. Use the `BaseModel` trait. It builds the Spatie query builder (`getQB()`) and has defaults, so a model declares these properties only to change them:
   - `$queryable`: columns that can be filtered, sorted and selected in addition to the fillable ones. Default: `['id']`.
   - `$defaultSort`: default sort column (`'name'`, `'-created_at'`).
   - `$exactFilters`: columns filtered with an exact match. Every other query field gets a partial (`LIKE`) filter, so always list ID and enum columns here. Without it, `filter[user_id]=1` also matches `11` and `21`.
   - `$scopedFilters`: local scopes exposed as filters.
   - `$relationship`: includable relations, keyed by the `snake_case` relation name, with the related model class. `BaseModel` adds `media` for a model that uses `Mediable`.
2. Never declare these properties on the `BaseModel` trait itself.
3. Use the `#[Fillable]`, `#[Hidden]` and `#[Appends]` attributes, not the properties.
4. Cast `created_at`, `updated_at` and `deleted_at` to `timestamp`.
   - **Why:** the API returns Unix timestamps.
5. Cast enum columns to their backed enum.
6. Use `SoftDeletes` on resource models, with `$table->softDeletes()` in the migration. Support tables (media, notifications, devices, temp files) are hard deleted.
   - **Why:** the `system:hard-delete-data` command removes soft deleted rows after `site.soft_delete_retention_days`.

### Resources

1. Use the `ResourceFilterable` trait and declare the model class: `/** @var class-string<Task> */ protected $model = Task::class;`.
   - **Why:** `ResourceFilterable` and the Scramble extractor read it.
2. Start `toArray()` with `$data = $this->fields();`. Then add relations and media to `$data` (see [responses.md](responses.md)).
   - **Why:** the response holds only the loaded columns and the requested `fields` and `appends`.

### Media

The client uploads a file through the signed URL flow first, then sends the file details (`filename`, `directory`, `size`, `mime_type`). The API stores them with Plank Mediable.

1. Add the tag and its storage directory to `config/media.php` (`tags.attachments`, `directory.attachments`). Read the tag with `config('media.tags.attachments')`.
2. Model: use the `Mediable` trait and list the tags in `$mediaTags`. Scramble reads `$mediaTags` to document `?media=`.
3. FormRequest: add `MediaRule::rules($tag, $nullable, $aggregateTypes, $multiple)` to the rules.
4. Service: save the model without the media field (`Arr::except($inputs, $tag)`), then call `$model->syncMedia(MediaHelper::attachMedia($inputs[$tag]), $tag)` in the same transaction.
5. Resource: return media with `MediaResource::collection($this->whenLoadedMedia($tag))`, or `new MediaResource($this->whenLoadedMedia($tag, true))` for a single file. The media appears only when the request has `?media={tag}`.

### Authentication

Use Laravel Passport (`auth:api` guard). For Passport details, use the `passport-development` skill if it is installed.
