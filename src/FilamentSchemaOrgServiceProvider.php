<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg;

use Arkatek\FilamentSchemaOrg\Commands\FilamentSchemaOrgCommand;
use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;
use Arkatek\FilamentSchemaOrg\Observers\SchemaMarkupObserver;
use Arkatek\FilamentSchemaOrg\Registry\SchemaRegistry;
use Arkatek\FilamentSchemaOrg\Support\SchemaHydrator;
use Arkatek\FilamentSchemaOrg\Testing\TestsFilamentSchemaOrg;
use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Arkatek\FilamentSchemaOrg\View\Components\Head;
use Filament\Support\Assets\AlpineComponent;
use Filament\Support\Assets\Asset;
use Filament\Support\Assets\Css;
use Filament\Support\Assets\Js;
use Filament\Support\Facades\FilamentAsset;
use Filament\Support\Facades\FilamentIcon;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Facades\Blade;
use Livewire\Features\SupportTesting\Testable;
use Spatie\LaravelPackageTools\Commands\InstallCommand;
use Spatie\LaravelPackageTools\Package;
use Spatie\LaravelPackageTools\PackageServiceProvider;

class FilamentSchemaOrgServiceProvider extends PackageServiceProvider
{
    public static string $name = 'filament-schema-org';

    public static string $viewNamespace = 'filament-schema-org';

    public function configurePackage(Package $package): void
    {
        /*
         * This class is a Package Service Provider
         *
         * More info: https://github.com/spatie/laravel-package-tools
         */
        $package->name(static::$name)
            ->hasCommands($this->getCommands())
            ->hasInstallCommand(function (InstallCommand $command) {
                $command
                    ->publishConfigFile()
                    ->publishMigrations()
                    ->askToRunMigrations()
                    ->askToStarRepoOnGitHub('arkatekid/filament-schema-org');
            });

        $configFileName = 'schema-org';

        if (file_exists($package->basePath("/../config/{$configFileName}.php"))) {
            $package->hasConfigFile($configFileName);
        }

        if (file_exists($package->basePath('/../database/migrations'))) {
            $package->hasMigrations($this->getMigrations());
        }

        if (file_exists($package->basePath('/../resources/lang'))) {
            $package->hasTranslations();
        }

        if (file_exists($package->basePath('/../resources/views'))) {
            $package->hasViews(static::$viewNamespace);
        }
    }

    public function packageRegistered(): void
    {
        $this->app->singleton(SchemaRegistry::class);
        $this->app->singleton(
            SchemaHydrator::class,
            fn ($app): SchemaHydrator => new SchemaHydrator($app->make(SchemaRegistry::class)),
        );
        $this->app->singleton(SchemaGraphCompiler::class);
        $this->app->singleton(
            RichResultsValidator::class,
            fn ($app): RichResultsValidator => new RichResultsValidator($app->make(SchemaRegistry::class)),
        );
        $this->app->singleton(FilamentSchemaOrg::class);
    }

    public function packageBooted(): void
    {
        SchemaMarkup::observe(SchemaMarkupObserver::class);

        Blade::component('filament-schema-org::head', Head::class);

        Blade::directive('filamentSchemaOrg', function (string $expression): string {
            $args = trim($expression) !== '' ? $expression : 'null';

            return '<?php echo app(\\' . SchemaGraphCompiler::class . "::class)->compileToScript({$args}); ?>";
        });

        // Asset Registration
        FilamentAsset::register(
            $this->getAssets(),
            $this->getAssetPackageName()
        );

        FilamentAsset::registerScriptData(
            $this->getScriptData(),
            $this->getAssetPackageName()
        );

        // Icon Registration
        FilamentIcon::register($this->getIcons());

        // Handle Stubs
        if (app()->runningInConsole()) {
            foreach (app(Filesystem::class)->files(__DIR__ . '/../stubs/') as $file) {
                $this->publishes([
                    $file->getRealPath() => base_path("stubs/filament-schema-org/{$file->getFilename()}"),
                ], 'filament-schema-org-stubs');
            }
        }

        // Testing
        Testable::mixin(new TestsFilamentSchemaOrg);
    }

    protected function getAssetPackageName(): ?string
    {
        return 'arkatek/filament-schema-org';
    }

    /**
     * @return array<Asset>
     */
    protected function getAssets(): array
    {
        return [
            // AlpineComponent::make('filament-schema-org', __DIR__ . '/../resources/dist/components/filament-schema-org.js'),
            // Css::make('filament-schema-org-styles', __DIR__ . '/../resources/dist/filament-schema-org.css'),
            // Js::make('filament-schema-org-scripts', __DIR__ . '/../resources/dist/filament-schema-org.js'),
        ];
    }

    /**
     * @return array<class-string>
     */
    protected function getCommands(): array
    {
        return [
            FilamentSchemaOrgCommand::class,
        ];
    }

    /**
     * @return array<string>
     */
    protected function getIcons(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getRoutes(): array
    {
        return [];
    }

    /**
     * @return array<string, mixed>
     */
    protected function getScriptData(): array
    {
        return [];
    }

    /**
     * @return array<string>
     */
    protected function getMigrations(): array
    {
        return [
            'create_schema_markups_table',
        ];
    }
}
