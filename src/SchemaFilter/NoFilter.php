<?php
namespace Apie\McpServer\SchemaFilter;

use cebe\openapi\spec\Schema;

class NoFilter implements SchemaFilterInterface
{
    public function filter(array|Schema|\stdClass $property): array
    {
        if ($property instanceof Schema) {
            $property = (array) $property->getSerializableData();
        }
        if ($property instanceof \stdClass) {
            $property = (array) $property;
        }
        $property['type'] ??= 'object';
        
        return (array) $property;
    }
}
