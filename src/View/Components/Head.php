<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\View\Components;

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\View\Component;

class Head extends Component
{
    /**
     * @param  array<int, array{name: string, url?: string|null}>|null  $breadcrumbs
     */
    public function __construct(
        public ?Model $model = null,
        public ?string $url = null,
        public ?string $routeName = null,
        public ?array $breadcrumbs = null,
        public ?string $nonce = null,
    ) {}

    public function script(): string
    {
        return app(SchemaGraphCompiler::class)->compileToScript(
            model: $this->model,
            url: $this->url,
            routeName: $this->routeName,
            breadcrumbs: $this->breadcrumbs,
            nonce: $this->nonce,
        );
    }

    public function render(): View
    {
        /** @var view-string $view */
        $view = 'filament-schema-org::components.head';

        return view($view);
    }
}
