<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Support;

use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Spatie\SchemaOrg\BaseType;
use Spatie\SchemaOrg\Type;

class SchemaHydrator
{
    public function __construct(
        protected ?SchemaRegistry $registry = null,
    ) {}

    public function hydrate(SchemaMarkup $markup): Type
    {
        return $this->hydrateFromArray($markup->schema_type, $markup->payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function hydrateFromArray(string $schemaType, array $payload): Type
    {
        if ($schemaType === 'CustomJsonLd') {
            unset($payload['@context']);

            return new RawSchemaType($payload);
        }

        if ($this->registry !== null && ($hydrated = $this->registry->hydrate($schemaType, $payload)) !== null) {
            return $hydrated;
        }

        $className = 'Spatie\\SchemaOrg\\' . $schemaType;

        if (class_exists($className) && is_subclass_of($className, BaseType::class)) {
            /** @var BaseType $instance */
            $instance = new $className;

            foreach ($payload as $key => $value) {
                $property = (string) $key;

                if ($property === '@context' || $property === '@type') {
                    continue;
                }

                $instance->setProperty($property, $value);
            }

            return $instance;
        }

        unset($payload['@context']);

        return new RawSchemaType(['@type' => $schemaType] + $payload);
    }
}
