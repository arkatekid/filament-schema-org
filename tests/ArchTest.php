<?php

declare(strict_types=1);

arch('uses strict types across package source')
    ->expect('Arkatek\FilamentSchemaOrg')
    ->toUseStrictTypes();

arch('enums are valid PHP enums')
    ->expect('Arkatek\FilamentSchemaOrg\Enums')
    ->toBeEnums();

arch('contracts are interfaces')
    ->expect('Arkatek\FilamentSchemaOrg\Contracts')
    ->toBeInterfaces();

arch('presets extend AbstractSchemaPreset')
    ->expect('Arkatek\FilamentSchemaOrg\Presets')
    ->toExtend('Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset')
    ->ignoring('Arkatek\FilamentSchemaOrg\Presets\AbstractSchemaPreset');
