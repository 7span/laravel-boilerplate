# API Docs (Scramble)

## Purpose

The project generates its API docs with `dedoc/scramble`. These rules give Scramble the information it cannot infer, so the docs match the real responses.

## Rules

### Controllers

1. Give each controller a `@tags` docblock and a `#[Group]` attribute with a `weight` that sets its order in the docs:

    ```php
    /**
     * @tags Task
     */
    #[Group('Task', weight: 40)]
    class TaskController extends Controller
    ```

2. Give every endpoint method a one-line summary docblock. Scramble uses it as the endpoint title.
3. Add `@unauthenticated` to public endpoints.
4. Scramble infers the detail response. Add `@response` to:
   - a list, because `paginationAttribute()` returns a paginator or a collection and Scramble then omits `links` and `meta`: `@response AnonymousResourceCollection<LengthAwarePaginator<TaskResource>>`.
   - a create, update or action endpoint, because the payload comes from a service array: `@response array{message: string, task: TaskResource}`. A delete endpoint uses `@response array{message: string}`.
5. Do not add `#[QueryParameter]` for the `getQB()` parameters. `App\Support\Scramble\GetQBParameterExtractor` documents them from the model:
   - `filter[*]` from the query fields, `$exactFilters` and `$scopedFilters`
   - `sort`, `limit` and `page` (lists only)
   - `include` from `$relationship`
   - `fields[*]`
   - `appends` from `$appends`
   - `media` from `$mediaTags`

   The extractor finds the model only when the controller action contains `TaskResource::collection(` or `new TaskResource(` (also inside `$this->resource(...)`), and the Resource has `protected $model`.
6. Use `#[QueryParameter]` only for a query parameter that `getQB()` does not read. Document conditional body fields with `#[BodyParameter]`:

    ```php
    #[BodyParameter('event_id', description: 'Event ID. Required when season_id is not provided.', required: false, type: 'integer', example: 1)]
    ```

### Models

1. Give every model a class docblock with `@property` for every column and `@property-read` for every appended attribute and relation.
2. Give every enum-backed field and every float or money field a `display_{field}` companion:
   1. `@property-read string|null $display_{field}` in the class docblock.
   2. The field in the `#[Appends]` attribute.
   3. A `protected function display{Field}(): Attribute` accessor.

### Resources

1. Put `#[SchemaName('Task')]` on every Resource class.
2. Add `@property Task $resource` to the class docblock.
3. Give every `toArray()` a complete `@return array{...}` docblock with exact types:
   - Money and price fields: `float|null`, not `string`.
   - Enum raw value: `string|null`.
   - Display labels: `string|null`.
   - Timestamps: `int|null`.
   - Relations: `UserResource|null`.
