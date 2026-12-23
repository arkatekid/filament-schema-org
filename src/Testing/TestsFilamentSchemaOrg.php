<?php

declare(strict_types=1);

namespace Arkatek\FilamentSchemaOrg\Testing;

use Arkatek\FilamentSchemaOrg\Validation\RichResultsValidator;
use Arkatek\FilamentSchemaOrg\Validation\ValidationIssue;
use Closure;
use Illuminate\Support\Arr;
use Livewire\Component;
use Livewire\Features\SupportTesting\Testable;
use PHPUnit\Framework\Assert;

/**
 * @mixin Testable<Component>
 */
class TestsFilamentSchemaOrg
{
    public function assertSchemaScriptRendered(): Closure
    {
        return function (): object {
            $testable = $this;
            $scripts = JsonLdTestHelper::extractJsonLdScripts($testable->html());

            Assert::assertNotEmpty($scripts, 'Expected at least one <script type="application/ld+json"> tag to be rendered.');

            return $testable;
        };
    }

    public function assertHasSchemaType(): Closure
    {
        return function (string $schemaType): object {
            $testable = $this;
            $nodes = JsonLdTestHelper::extractSchemaNodes($testable->html());
            $types = JsonLdTestHelper::extractNodeTypes($nodes);

            Assert::assertContains(
                $schemaType,
                $types,
                "Expected rendered JSON-LD @graph to contain schema type [{$schemaType}]. Found: [" . implode(', ', $types) . '].',
            );

            return $testable;
        };
    }

    public function assertSchemaProperty(): Closure
    {
        return function (string $schemaType, string $property, mixed $expected): object {
            $testable = $this;
            $nodes = JsonLdTestHelper::extractSchemaNodes($testable->html());
            $matchingNodes = JsonLdTestHelper::filterNodesByType($nodes, $schemaType);

            Assert::assertNotEmpty(
                $matchingNodes,
                "No JSON-LD node found with @type [{$schemaType}].",
            );

            $found = false;

            foreach ($matchingNodes as $node) {
                if (Arr::has($node, $property) && data_get($node, $property) === $expected) {
                    $found = true;

                    break;
                }
            }

            Assert::assertTrue(
                $found,
                "Expected schema type [{$schemaType}] to have property [{$property}] matching the expected value.",
            );

            return $testable;
        };
    }

    public function assertSchemaGraphValid(): Closure
    {
        return function (): object {
            $testable = $this;
            $nodes = JsonLdTestHelper::extractSchemaNodes($testable->html());

            Assert::assertNotEmpty($nodes, 'Expected at least one JSON-LD node to validate.');

            $validator = app(RichResultsValidator::class);
            $errorMessages = [];

            foreach ($nodes as $node) {
                $type = $node['@type'] ?? null;

                if (! is_string($type) || $type === '') {
                    continue;
                }

                $result = $validator->validatePayload($type, $node);

                if ($result->hasErrors()) {
                    $messages = array_map(
                        static fn (ValidationIssue $issue): string => $issue->message,
                        $result->errors,
                    );
                    $errorMessages[] = "[{$type}] " . implode('; ', $messages);
                }
            }

            Assert::assertEmpty(
                $errorMessages,
                "Expected rendered JSON-LD @graph to have zero Rich Results errors, got:\n" . implode("\n", $errorMessages),
            );

            return $testable;
        };
    }
}
