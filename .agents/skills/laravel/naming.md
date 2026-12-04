# Naming

## Purpose

Names that tell the reader the type and role of a thing without opening it.

## Rules

### Routes

| Rule                                         | ❌ Wrong                                   | ✅ Correct                                     |
| -------------------------------------------- | ------------------------------------------ | ---------------------------------------------- |
| URLs are `kebab-case`                        | `/errorOccurrences`                        | `/error-occurrences`                           |
| Route parameters are the singular resource name in `snake_case` | `{userId}`, `{user_id}`         | `{user}`, `{blog_post}`                        |
| Nest a child resource under its parent, one level deep | `/error-occurrences/1`           | `/errors/1/occurrences`                        |
| Route names are `kebab-case` with dots       | `forgotPasswordVerifyOtp`                  | `forgot-password.verify-otp`                   |
| The HTTP verb carries the action, not the URL | `/getOrders`, `/create-order`, `/orders/delete` | `GET /orders`, `POST /orders`, `DELETE /orders/{order}` |

Use `GET` to read, `POST` to create, `PUT`/`PATCH` to update and `DELETE` to destroy.

### Permissions

Name permissions `{resources}.{action}`, with the resource plural and `snake_case`: `tasks.view`, `tasks.create`, `tasks.update`, `tasks.delete`, `tasks.change_status`.

### Booleans

Name every boolean with a prefix so its type is clear. This applies to PHP variables, methods, model attributes, database columns, array keys, config keys, validation keys and JSON fields.

| Context                    | Style      | Examples                                                       |
| -------------------------- | ---------- | -------------------------------------------------------------- |
| PHP variable               | camelCase  | `$isActive`, `$hasPermission`, `$withDiscount`, `$allowsGuests` |
| PHP method                 | camelCase  | `isRegistered()`, `hasOutstandingBalance()`, `allowsRefund()`  |
| Model attribute, accessor  | snake_case | `is_active`, `has_verified_email`, `allows_refund`             |
| Database column            | snake_case | `is_active`, `has_paid`, `is_mandatory`, `allow_guest`         |
| Array, config or JSON key  | snake_case | `is_featured`, `has_media`, `with_vat`, `allow_resell`         |

Accepted prefixes: `is_`, `has_`, `with_`, `allow_`, `allows_`, `can_`, `should_`, `needs_`, `uses_`.

Flag a boolean without one of these prefixes (`$active`, `$paid`, `mandatory`).

### Classes

| Class            | Name                              | Example                        |
| ---------------- | --------------------------------- | ------------------------------ |
| CRUD controller  | `{Resource}Controller`            | `TaskController`               |
| Action controller | `{Resource}{Action}Controller`   | `TaskStatusController`         |
| FormRequest      | `{Resource}/{Action}Request`      | `Task/UpsertRequest`           |
| Resource         | `{Resource}/Resource`             | `Task/Resource`                |
| Service          | `{Resource}Service`               | `TaskService`                  |
| Enum             | `{Resource}{Field}`               | `TaskStatus`                   |
| Job              | Action                            | `SendEmailNotification`        |
| Command          | Action                            | `PublishScheduledPosts`        |
| Mailable         | Purpose                           | `AccountActivated`             |

Do not add a `Command`, `Mail`, `Job`, `Notification`, `Event` or `Listener` suffix; Laravel does not use one for these classes (`make:command SendEmails`, `make:mail OrderShipped`).

Import a Resource with an alias: `use App\Http\Resources\Task\Resource as TaskResource;`.
