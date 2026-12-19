<?php

declare(strict_types=1);

namespace SJS\Neos\MCP\FeatureSet\Agent\Tests\Unit;

use PHPUnit\Framework\TestCase;
use SJS\Flow\MCP\FeatureSet\FeatureSetInterface;
use SJS\Neos\MCP\FeatureSet\Agent\KnowledgeFeatureSet\GetContextTool;

final class KnowledgeConfigurationTest extends TestCase
{
    /** @dataProvider malformedTopics */
    public function testTopicConfigurationRequiresStringNamesAndPaths(array $files): void
    {
        $featureSet = $this->createMock(FeatureSetInterface::class);
        $featureSet->method('getOptions')->willReturn(['files' => $files]);
        $this->expectException(\InvalidArgumentException::class);
        new GetContextTool($featureSet);
    }

    public static function malformedTopics(): array
    {
        return [
            'numeric topic names' => [['resource://Example/Private/topic.md']],
            'non-string path' => [['topic' => ['invalid']]],
        ];
    }

    public function testValidTopicsAreAdvertisedInTheSchema(): void
    {
        $featureSet = $this->createMock(FeatureSetInterface::class);
        $featureSet->method('getOptions')->willReturn(['files' => ['topic' => 'resource://Example/Private/topic.md']]);
        $tool = new GetContextTool($featureSet);
        $schema = \json_decode(\json_encode($tool, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR);
        self::assertSame(['topic'], $schema['inputSchema']['properties']['topic']['enum']);
    }
}
