# Laravel checks

Read installed versions and repository conventions. The following are review questions, not universal architecture requirements.

## Queries and resources

Trace query growth through callers, eager loading, accessors, and serialization. Already loaded relationship access is not an extra query. Describe the request parameters that trigger an N+1. Fixed two-row writes and bounded repeated queries are not automatically Errors.

Before recommending bulk writes, verify events, observers, casts, timestamps, tenant scopes, and transactions. Before removing a refresh or repeated query, inspect intervening mutations and locking. Nested collection callbacks and nested loops can have identical complexity.

Discover any dynamic includes, appends, resource filtering, and custom builders. Fields intentionally selected by clients need not appear by default. `whenLoaded()` deliberately omits unloaded relations. Require default display accessors only when the API contract calls for them. For documentation, check actual serialization types; decimal casts commonly return strings.

## Validation and authorization

Trace route middleware, policies, gates, request authorization, and tenant scopes together. Report a missing protection only after checking the complete path. Authorization in a FormRequest is valid unless an explicit project rule chooses another location. An `_id` suffix alone does not prove a foreign key or missing validation; inspect scoped existence checks and input semantics.

Preserve enum validation subsets. A restriction to allowed cases is not a defect merely because it uses `Rule::in()`.

## Project conventions

Discover route naming and nesting, command feedback, dependency injection, response wrappers, service names, and notification patterns locally. Constructor injection used by one method, direct mailables, console output, `$casts`, `DB::transaction()`, and inline validation are not inherently incorrect. Apply stricter conventions only when this repository establishes them.

Check configuration caching implications for `env()` outside configuration files. Assess pagination and command batch processing against actual dataset size. Verify translation storage and fallback conventions, including JSON translations, before claiming a key is missing.

## Migrations and API documentation

Check deployment history before treating an existing migration as already shipped. Evaluate rollback, nullable/default choices, indexes, and column changes against database version, data, and intended semantics. A nullable monetary field or an intentionally irreversible migration needs context, not a blanket prohibition.

Load Scramble-specific requirements only if the project uses Scramble. Check documented response fields and types against the actual endpoint contract; do not impose attributes or display companions copied from another project.
