<?php
namespace Apie\McpServer\SchemaFilter;

use cebe\openapi\spec\Schema;

interface SchemaFilterInterface
{
    public function filter(array|Schema|\stdClass $property): array;
}
