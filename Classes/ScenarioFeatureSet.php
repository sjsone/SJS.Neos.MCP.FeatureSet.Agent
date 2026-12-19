<?php

declare(strict_types=1);

namespace SJS\Neos\MCP\FeatureSet\Agent;

use SJS\Flow\MCP\Domain\MCP\Tool\Input;
use Neos\Flow\Annotations as Flow;
use SJS\Flow\MCP\FeatureSet\AbstractFeatureSet;
use SJS\Neos\MCP\FeatureSet\Agent\ScenarioFeatureSet\ListScenariosTool;
use SJS\Neos\MCP\FeatureSet\Agent\ScenarioFeatureSet\GetScenarioTool;

#[Flow\Scope("singleton")]
class ScenarioFeatureSet extends AbstractFeatureSet
{
    public function initialize(): void
    {
        $listTool = $this->addToolAndReturnNewInstance(ListScenariosTool::class);
        $getTool = $this->addToolAndReturnNewInstance(GetScenarioTool::class);

        // Configure scenario tools with catalog from options
        $scenarios = Input::object($this->options['scenarios'] ?? [], 'scenario catalog');
        $catalog = [];
        foreach ($scenarios as $name => $entry) {
            $entry = Input::object($entry, "scenario $name");
            $catalog[$name] = [
                'file' => Input::string($entry['file'] ?? null, "scenario $name file"),
                'title' => Input::string($entry['title'] ?? null, "scenario $name title"),
                'description' => Input::string($entry['description'] ?? null, "scenario $name description"),
            ];
        }
        $listTool->setCatalog($catalog);
        $getTool->setCatalog($catalog);
    }
}
