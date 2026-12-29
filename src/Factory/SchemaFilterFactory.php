<?php
namespace Apie\McpServer\Factory;

use Apie\McpServer\SchemaFilter\GeminiFilter;
use Apie\McpServer\SchemaFilter\SchemaFilterInterface;

class SchemaFilterFactory
{
    public function create(): SchemaFilterInterface
    {
        return new GeminiFilter();
    }
}
