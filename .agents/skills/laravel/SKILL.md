---
name: laravel
description: "7Span Laravel API rules: endpoint layers (routes, controllers, FormRequests, services, models, resources), authorization, media, response shapes, errors, query parameters, PHP code style, naming and Scramble API docs. Use when building, reviewing or refactoring a Laravel REST API."
---

# Laravel API

How to build Laravel REST APIs: the architecture and implementation choices that stay the same across projects. Read the file that matches the task.

For general Laravel practices, use Laravel Boost. Where this skill and Boost disagree, this skill wins (see [Overrides](#overrides)).

Where existing project code differs from these rules, follow the rules in the code you write or change. Do not refactor other code unless the user asks.

| Topic        | File                               | Use when                                                                                         |
| ------------ | ---------------------------------- | ------------------------------------------------------------------------------------------------ |
| API endpoint | [api-endpoint.md](api-endpoint.md) | Adding or changing routes, controllers, FormRequests, services, models, resources, permissions or media |
| Responses    | [responses.md](responses.md)       | Returning data, messages or errors, or building a list with query parameters                     |
| Code style   | [code-style.md](code-style.md)     | Writing PHP: comments, docblocks, enums, config, Artisan commands, notifications, migrations, tests |
| API docs     | [scramble.md](scramble.md)         | Adding the docblocks and attributes that Scramble needs                                          |
| Naming       | [naming.md](naming.md)             | Naming routes, permissions, booleans or classes                                                  |

## Base Project

The rules assume that the project is built on the [Laravel boilerplate](https://github.com/7span/laravel-boilerplate) and has these classes and setup. If one is missing, take it from the boilerplate. Do not write a different version.

| Name                                           | Used for                                                         |
| ---------------------------------------------- | ---------------------------------------------------------------- |
| `BaseModel` trait                              | Spatie query builder (`getQB()`) and filter defaults on models   |
| `PaginationTrait`                              | `paginationAttribute()` for every list                           |
| `ResourceFilterable` trait                     | `fields()` in Resources and the model lookup for Scramble        |
| `CustomException`                              | Business errors                                                  |
| `ApiResponser` trait (`app/Traits/ApiResponser.php`) | Response shapes in controllers                             |
| `MediaRule`, `MediaHelper`, `App\Http\Resources\Media\Resource` (imported as `MediaResource`) | Media validation, sync and output (Plank Mediable) |
| `App\Support\Scramble\GetQBParameterExtractor` | Scramble docs for the `getQB()` query parameters                 |
| `auth:api` guard, `notification-read` and `role` middleware | Authenticated and admin routes (Laravel Passport, Spatie) |
| `config/site.php`, `config/media.php`          | Application settings and media tags                              |

## New Endpoint Checklist

Build a new resource in this order.

1. Enum for each status or type column and its labels in `lang/{locale}/enum.php`.
2. Migration.
3. Model with `BaseModel` and filters, and its factory.
4. Media tag and directory in `config/media.php`, if the model has files.
5. FormRequest.
6. Resource.
7. Service.
8. Controllers.
9. Routes.
10. Permissions for each action (see Authorization in [api-endpoint.md](api-endpoint.md)) in `PermissionSeeder`, assigned to roles.
11. New message keys in `lang/{locale}/message.php` for all locales.

## Overrides

### Laravel Boost

These rules contradict Laravel Boost on purpose. Follow the linked rule, do not mix in the Boost default:

1. FormRequest for every input ([FormRequests](api-endpoint.md#formrequests)). Boost allows inline `$request->validate()`.
2. Read endpoints load by ID through `getQB()` ([Route Model Binding](api-endpoint.md#route-model-binding)). Boost prefers route model binding.
3. `timestamp` cast for `created_at`, `updated_at` and `deleted_at` ([Models](api-endpoint.md#models)). Boost keeps the datetime cast.
4. No tests unless the user asks ([Tests](code-style.md#tests)). Boost assumes tests are part of the change.
5. Every Notification is queued ([Notifications and Email](code-style.md#notifications-and-email)). Boost queues only slow notifications.

### Conventions Skill

These rules override the [conventions](../conventions/SKILL.md) skill for PHP code:

1. PHP class files use `PascalCase` names that match the class, not `kebab-case`. Config, lang, route and migration files keep Laravel's names.
   - **Why:** PSR-4 autoloading finds a class only when the file name matches the class name.
2. Put static values in backed enums or in `config/site.php`, not in a `constants` folder.
