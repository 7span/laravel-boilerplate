<?php

namespace App\Traits;

use Spatie\QueryBuilder\QueryBuilder;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\AllowedInclude;
use Spatie\Translatable\HasTranslations;

/**
 * Spatie Query Builder setup. Optional model properties:
 *
 * @property array<string, array<string, class-string>> $relationship e.g. ['user' => ['model' => User::class]]
 * @property array<int, string> $queryable Extra fields not in $fillable, e.g. ['id', 'created_at']
 * @property array<int, string> $exactFilters Fields filtered with "=" instead of LIKE, e.g. ['otp']
 * @property array<int, string> $scopedFilters Fields filtered by a scope, e.g. ['is_read'] (needs scopeIsRead())
 * @property string $defaultSort Sort used when the request has no sort, e.g. '-created_at'
 */
trait BaseModel
{
    use HasTranslations;

    public function getQB(): QueryBuilder
    {
        $query = QueryBuilder::for(static::class)
            ->allowedFields($this->getQueryFieldsWithRelationship())
            ->allowedIncludes($this->getAllowedIncludes())
            ->allowedFilters($this->getAllowedFilters())
            ->allowedSorts($this->getQueryFields());

        if (isset($this->defaultSort)) {
            $query->defaultSort($this->defaultSort);
        }

        return $query;
    }

    /** $queryable (default ['id']) + $fillable. Also used by ResourceFilterable. */
    public function getQueryFields(): array
    {
        return array_unique([...$this->getQueryable(), ...$this->getFillable()]);
    }

    /** Own fields + related fields prefixed with the table name, e.g. users.first_name */
    public function getQueryFieldsWithRelationship(): array
    {
        $fields = $this->getQueryFields();

        foreach ($this->getRelationship() as $relationship) {
            $relationshipObj = new $relationship['model']();
            $tableName = $relationshipObj->getTable();

            $relatedFields = method_exists($relationshipObj, 'getQueryFields')
                ? $relationshipObj->getQueryFields()
                : $relationshipObj->getFillable();

            foreach ($relatedFields as $field) {
                $fields[] = $tableName . '.' . $field;
            }
        }

        return array_unique($fields);
    }

    public function getRelationship(): array
    {
        return $this->relationship ?? [];
    }

    /**
     * Generate allowedIncludes array using snake_case keys as API aliases and camelCase as relationship methods.
     */
    public function getAllowedIncludes(): array
    {
        $includes = [];
        foreach (array_keys($this->getRelationship()) as $alias) {
            // Convert snake_case alias to camelCase method name
            $camel = lcfirst(str_replace(' ', '', ucwords(str_replace('_', ' ', $alias))));
            $includes[] = AllowedInclude::relationship($alias, $camel);
        }

        return $includes;
    }

    /**
     * GET /users?appends=display_status,display_mobile_no
     * Adds the requested accessors to the default $appends of the model.
     */
    public function getAppends(): array
    {
        $requested = explode(',', (string) request()->get('appends', ''));
        $allowed = array_filter($requested, fn ($name) => $name !== '' && $this->hasAttribute($name));

        return array_unique([...$this->appends, ...$allowed]);
    }

    /**
     * Each field gets exactly one filter type:
     * - scope:   fields in $scopedFilters   filter[is_read]=1  -> scopeIsRead()
     * - exact:   fields in $exactFilters    filter[otp]=12     -> otp = 12
     * - partial: every other field          filter[name]=ind   -> name LIKE %ind%
     */
    protected function getAllowedFilters(): array
    {
        $fields = $this->getQueryFields();
        $scoped = $this->scopedFilters ?? [];

        $exact = array_diff($this->exactFilters ?? [], $scoped);
        $partial = array_diff($fields, $exact, $scoped);

        return [
            ...$partial,
            ...array_map(fn ($field) => AllowedFilter::exact($field), $exact),
            ...array_map(fn ($field) => AllowedFilter::scope($field), $scoped),
        ];
    }

    private function getQueryable(): array
    {
        return ! empty($this->queryable) ? $this->queryable : ['id'];
    }
}
