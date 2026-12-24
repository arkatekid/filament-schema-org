<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Presets;

use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Filament\Forms\Components\Field;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Component;
use Illuminate\Support\Facades\Storage;
use Spatie\SchemaOrg\Type;

abstract class AbstractSchemaPreset
{
    abstract public static function type(): string;

    abstract public static function label(): string;

    abstract public static function description(): string;

    /**
     * @return array<int, Component>
     */
    abstract public static function formSchema(): array;

    /**
     * @param  array<string, mixed>  $payload
     */
    abstract public static function hydrate(array $payload): Type;

    /**
     * @return list<SchemaScope>
     */
    public static function supportedScopes(): array
    {
        return [
            SchemaScope::Global,
            SchemaScope::Route,
            SchemaScope::Model,
        ];
    }

    /**
     * @return list<string>
     */
    public static function requiredFields(): array
    {
        return [];
    }

    /**
     * @return list<string>
     */
    public static function recommendedFields(): array
    {
        return [];
    }

    /**
     * Heroicon name representing this preset inside the guided picker.
     */
    public static function icon(): string
    {
        return 'heroicon-o-code-bracket';
    }

    /**
     * Plain-language guidance describing who or which page should use this preset.
     */
    public static function recommendedFor(): string
    {
        return '';
    }

    /**
     * @return array<string, mixed>
     */
    public static function defaultPayload(): array
    {
        return [];
    }

    protected static function makeImageInput(
        string $name,
        string $label,
        string $placeholder,
        string $helper,
        bool $multiple = false,
    ): Field {
        if ((bool) config('schema-org.media.use_file_upload', false)) {
            $disk = config('schema-org.media.disk', 'public');
            $disk = is_string($disk) && trim($disk) !== '' ? trim($disk) : 'public';

            $directory = config('schema-org.media.directory', 'schema-org');
            $directory = is_string($directory) && trim($directory) !== '' ? trim($directory, '/') : 'schema-org';

            return FileUpload::make($name)
                ->label($label)
                ->helperText($helper)
                ->image()
                ->disk($disk)
                ->directory($directory)
                ->multiple($multiple);
        }

        if ($multiple) {
            return TagsInput::make($name)
                ->label($label)
                ->placeholder($placeholder)
                ->helperText($helper)
                ->splitKeys(['Tab', ',']);
        }

        return TextInput::make($name)
            ->label($label)
            ->placeholder($placeholder)
            ->helperText($helper)
            ->url();
    }

    /**
     * Resolve relative storage paths to public URLs while keeping absolute URLs intact.
     */
    protected static function mediaUrl(string $value): string
    {
        $trimmed = trim($value);

        if ($trimmed === '' || preg_match('#^https?://#i', $trimmed) === 1 || str_starts_with($trimmed, '/')) {
            return $trimmed;
        }

        $disk = config('schema-org.media.disk', 'public');
        $disk = is_string($disk) && trim($disk) !== '' ? trim($disk) : 'public';

        return Storage::disk($disk)->url($trimmed);
    }

    /**
     * @param  array<string, mixed>  $payload
     */
    protected static function stringValue(array $payload, string ...$keys): ?string
    {
        foreach ($keys as $key) {
            $value = $payload[$key] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }

        return null;
    }

    /**
     * Normalize a string, comma-separated string, or array of strings into a clean list.
     *
     * @param  array<string, mixed>  $payload
     * @return list<string>
     */
    protected static function stringListValue(array $payload, string ...$keys): array
    {
        foreach ($keys as $key) {
            $value = $payload[$key] ?? null;

            if (is_string($value) && trim($value) !== '') {
                return [trim($value)];
            }

            if (is_array($value)) {
                $items = [];

                foreach ($value as $item) {
                    if (is_string($item) && trim($item) !== '') {
                        $items[] = trim($item);
                    }
                }

                if ($items !== []) {
                    return $items;
                }
            }
        }

        return [];
    }
}
