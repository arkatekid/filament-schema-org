<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Tests\Fixtures;

use Arkatek\FilamentSchemaOrg\Concerns\InteractsWithSchemaOrg;
use Arkatek\FilamentSchemaOrg\Contracts\HasSchemaOrg;
use Illuminate\Database\Eloquent\Model;
use Spatie\SchemaOrg\Schema;

/**
 * @property int $id
 * @property string $title
 */
class TestArticle extends Model implements HasSchemaOrg
{
    use InteractsWithSchemaOrg;

    protected $table = 'test_articles';

    protected $guarded = [];

    public function defaultSchemaOrg(): array
    {
        return [
            Schema::article()->headline($this->title),
        ];
    }
}
