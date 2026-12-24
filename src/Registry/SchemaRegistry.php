<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Registry;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset;
use Arkatek\FilamentSchemaOrg\Presets\ArticlePreset;
use Arkatek\FilamentSchemaOrg\Presets\BreadcrumbListPreset;
use Arkatek\FilamentSchemaOrg\Presets\CoursePreset;
use Arkatek\FilamentSchemaOrg\Presets\CustomJsonLdPreset;
use Arkatek\FilamentSchemaOrg\Presets\EventPreset;
use Arkatek\FilamentSchemaOrg\Presets\FAQPagePreset;
use Arkatek\FilamentSchemaOrg\Presets\HowToPreset;
use Arkatek\FilamentSchemaOrg\Presets\LocalBusinessPreset;
use Arkatek\FilamentSchemaOrg\Presets\OrganizationPreset;
use Arkatek\FilamentSchemaOrg\Presets\ProductPreset;
use Arkatek\FilamentSchemaOrg\Presets\ReviewPreset;
use Arkatek\FilamentSchemaOrg\Presets\ServicePreset;
use Arkatek\FilamentSchemaOrg\Presets\SoftwareApplicationPreset;
use Arkatek\FilamentSchemaOrg\Presets\VideoObjectPreset;
use Arkatek\FilamentSchemaOrg\Presets\WebSitePreset;
use Filament\Schemas\Components\Component;
use InvalidArgumentException;
use Spatie\SchemaOrg\Type;

class SchemaRegistry
{
    /**
     * @var array<string, class-string<AbstractSchemaPreset>>
     */
    protected array $presets = [];

    public function __construct()
    {
        $this->registerMany([
            OrganizationPreset::class,
            WebSitePreset::class,
            ArticlePreset::class,
            BreadcrumbListPreset::class,
            FAQPagePreset::class,
            ProductPreset::class,
            ServicePreset::class,
            LocalBusinessPreset::class,
            CoursePreset::class,
            EventPreset::class,
            HowToPreset::class,
            SoftwareApplicationPreset::class,
            ReviewPreset::class,
            VideoObjectPreset::class,
            CustomJsonLdPreset::class,
        ]);
    }

    public function register(string $presetClass): self
    {
        if (! is_subclass_of($presetClass, AbstractSchemaPreset::class)) {
            throw new InvalidArgumentException(sprintf(
                'Schema preset [%s] must extend %s.',
                $presetClass,
                AbstractSchemaPreset::class,
            ));
        }

        $this->presets[$presetClass::type()] = $presetClass;

        return $this;
    }

    /**
     * @param  array<int, class-string<AbstractSchemaPreset>>  $presetClasses
     */
    public function registerMany(array $presetClasses): self
    {
        foreach ($presetClasses as $presetClass) {
            $this->register($presetClass);
        }

        return $this;
    }

    public function has(string $type): bool
    {
        return array_key_exists($type, $this->presets);
    }

    /**
     * @return class-string<AbstractSchemaPreset>|null
     */
    public function get(string $type): ?string
    {
        return $this->presets[$type] ?? null;
    }

    /**
     * @return array<string, class-string<AbstractSchemaPreset>>
     */
    public function all(): array
    {
        return $this->presets;
    }

    /**
     * @return array<string, class-string<AbstractSchemaPreset>>
     */
    public function forScope(SchemaScope $scope): array
    {
        return array_filter(
            $this->presets,
            fn (string $presetClass): bool => in_array($scope, $presetClass::supportedScopes(), true),
        );
    }

    /**
     * @return array<string, string>
     */
    public function options(?SchemaScope $scope = null): array
    {
        $presets = $scope !== null ? $this->forScope($scope) : $this->presets;
        $options = [];

        foreach ($presets as $type => $presetClass) {
            $options[$type] = $presetClass::label();
        }

        return $options;
    }

    /**
     * Rich HTML options for the guided Filament Select picker (used with ->allowHtml()).
     *
     * @return array<string, string>
     */
    public function richOptions(?SchemaScope $scope = null): array
    {
        $presets = $scope !== null ? $this->forScope($scope) : $this->presets;
        $options = [];

        foreach ($presets as $type => $presetClass) {
            $label = e($presetClass::label());
            $description = e($presetClass::description());
            $recommended = trim($presetClass::recommendedFor());

            $html = '<div class="fso-preset-option">'
                . '<div class="fso-preset-option__title">' . $label . '</div>'
                . '<div class="fso-preset-option__desc">' . $description . '</div>';

            if ($recommended !== '') {
                $html .= '<div class="fso-preset-option__hint">' . e($recommended) . '</div>';
            }

            $html .= '</div>';
            $options[$type] = $html;
        }

        return $options;
    }

    /**
     * @return array<int, Component>
     */
    public function formSchemaFor(string $type): array
    {
        $presetClass = $this->get($type);

        if ($presetClass === null) {
            return [];
        }

        return $presetClass::formSchema();
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    public function hydrate(string $type, array $payload): ?Type
    {
        $presetClass = $this->get($type);

        if ($presetClass === null) {
            return null;
        }

        return $presetClass::hydrate($payload);
    }
}
