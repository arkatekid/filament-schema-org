<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Observers;

use Arkatek\FilamentSchemaOrg\Compiler\SchemaGraphCompiler;
use Arkatek\FilamentSchemaOrg\Enums\SchemaScope;
use Arkatek\FilamentSchemaOrg\Models\SchemaMarkup;

class SchemaMarkupObserver
{
    public function __construct(
        protected SchemaGraphCompiler $compiler,
    ) {}

    public function saved(SchemaMarkup $markup): void
    {
        $this->invalidate($markup);
    }

    public function deleted(SchemaMarkup $markup): void
    {
        $this->invalidate($markup);
    }

    public function restored(SchemaMarkup $markup): void
    {
        $this->invalidate($markup);
    }

    protected function invalidate(SchemaMarkup $markup): void
    {
        if (
            $markup->scope === SchemaScope::Model
            && $markup->model_type !== null
            && $markup->model_id !== null
        ) {
            $this->compiler->clearModelCache($markup->model_type, (string) $markup->model_id);

            return;
        }

        $this->compiler->clearGlobalCache();
    }
}
