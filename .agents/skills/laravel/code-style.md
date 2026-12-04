# Code Style

## Purpose

PHP rules that Pint, Larastan and Laravel Boost do not decide.

## Rules

### PHP

1. Use short nullable notation: `?string`, not `string|null`.
2. Never use single-letter variable names: `$exception`, not `$e`; `$request`, not `$r`.
3. Use string interpolation, not concatenation: `"Hello, {$user->name}!"`, not `'Hello, ' . $user->name . '!'`.

### Comments

1. Follow the [comments](../conventions/comments.md) convention.
2. Two PHP exceptions to these rules:
   - Controller method summaries are required (see [scramble.md](scramble.md)).
   - PHPDoc type tags (`@param`, `@return`, `@var`) are type information for Larastan, not comments.
3. When you create a file with Artisan, remove Laravel's default stub comments, such as "Run the migrations." or "Get the validation rules that apply to the request.".

### Docblocks

1. Do not add a docblock to a fully typed method unless it needs a description.
2. Import class names used in docblocks. Never use a fully qualified name in a docblock.
3. Use a one-line docblock when possible: `/** @var string */`.
4. Put the most common type first in a union: `/** @var Collection|VendorCollection */`.
5. If one parameter needs a docblock, document all parameters.
6. In an array shape, put each key on its own line.

### Control Flow

1. Name intermediate results. Assign a call's result to a named variable before passing it to another call, instead of nesting the calls in one line:

    ```php
    $posts = $this->postObj->getQB();

    return $this->paginationAttribute($posts);
    ```

### Whitespace

1. Add a blank line between statements, except in a sequence of equivalent single-line operations.

### Queries

1. For N+1 queries, eager loading, `toBase()` and `chunkById()`, follow the Boost `laravel-best-practices` skill.

### Enums

1. Use backed enums in `app/Enums` with `UPPER_CASE` case names (`TaskStatus::IN_PROGRESS`).
2. Give every enum a `label()` method that reads `lang/{locale}/enum.php` with a key named after the enum: `__("enum.task_status.{$this->value}")`.
   - **Why:** a shared flat key (`enum.active`) mixes the labels of different enums.
3. Use enum cases everywhere (comparisons, `where()`, `match` arms), never raw strings: `$task->status === TaskStatus::COMPLETED`. Read `->value` only where a raw value is needed.

### Configuration

1. Add application settings to `config/site.php`. Do not create a new config file for them.
2. When a class uses a config value more than once, read it once into a typed property in the constructor: `$this->attachmentsTag = config()->string('media.tags.attachments');`.

### Artisan Commands

1. Always give feedback. Print the item before you process it, show progress in loops, and print a summary at the end:

    ```php
    $this->output->title('Command started');

    $items->each(function (Item $item): void {
        $this->info("Processing item id `{$item->id}`...");
        $this->processItem($item);
    });

    $this->comment("Processed {$items->count()} items.");
    $this->output->success('Command completed successfully');
    ```

2. Log scheduled command output to `laravel.log`.
3. Add a dry-run option only to destructive commands.

### Notifications and Email

1. Send every notification and email through a Notification class with `$user->notify()` or `Notification::send()`.
2. Never send a Mailable directly from a controller or service.
3. Every Notification class implements `ShouldQueue`.

### Migrations

1. A foreign key to an owning parent cascades: `$table->foreignId('user_id')->constrained()->cascadeOnDelete();`.
2. A nullable reference to an author is set to null: `$table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();`.

### Tests

1. Do not write tests by default. Create or update Pest tests only when the user asks for them.
2. If you change code that a test covers, update that test so it passes. Do not add new tests on your own.
3. Do not write comments in tests. The test name describes the behavior.

### Quality Checks

1. If the project has `phpstan.neon` or `phpstan.neon.dist`, run Larastan on the changed code and fix every error. Use the composer script when one exists (`composer test:types`), otherwise `vendor/bin/phpstan analyse`. Never lower the level, remove rules or add ignore entries.
2. If PHP Insights is installed, run `php artisan insights` before you finish a non-trivial change and keep all four scores at or above the configured floors.
