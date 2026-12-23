<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Database\Factories;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Database\Eloquent\Model;

/**
 * @extends Factory<SchemaMarkup>
 */
class SchemaMarkupFactory extends Factory
{
    protected $model = SchemaMarkup::class;

    public function definition(): array
    {
        return [
            'scope' => SchemaScope::Global,
            'model_type' => null,
            'model_id' => null,
            'route_pattern' => null,
            'schema_type' => 'Organization',
            'payload' => [
                'name' => $this->faker->company(),
                'url' => $this->faker->url(),
            ],
            'is_active' => true,
            'priority' => 0,
        ];
    }

    public function global(): static
    {
        return $this->state(fn (): array => [
            'scope' => SchemaScope::Global,
            'model_type' => null,
            'model_id' => null,
            'route_pattern' => null,
        ]);
    }

    public function forRoute(string $pattern = '/'): static
    {
        return $this->state(fn (): array => [
            'scope' => SchemaScope::Route,
            'model_type' => null,
            'model_id' => null,
            'route_pattern' => $pattern,
        ]);
    }

    public function forModel(Model $model): static
    {
        return $this->state(fn (): array => [
            'scope' => SchemaScope::Model,
            'model_type' => $model->getMorphClass(),
            'model_id' => $model->getKey(),
            'route_pattern' => null,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn (): array => [
            'is_active' => false,
        ]);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function ofType(string $schemaType, array $payload = []): static
    {
        return $this->state(fn (): array => [
            'schema_type' => $schemaType,
            'payload' => $payload,
        ]);
    }

    public function withPriority(int $priority): static
    {
        return $this->state(fn (): array => [
            'priority' => $priority,
        ]);
    }
}
