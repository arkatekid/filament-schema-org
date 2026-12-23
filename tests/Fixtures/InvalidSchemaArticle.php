<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Tests\Fixtures;

use Arkatek\FilamentSchemaOrg\Concerns\InteractsWithSchemaOrg;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $title
 */
class InvalidSchemaArticle extends Model
{
    use InteractsWithSchemaOrg;

    protected $table = 'test_articles';

    protected $guarded = [];

    /**
     * @return array<int, mixed>
     */
    public function defaultSchemaOrg(): array
    {
        return ['invalid'];
    }
}
