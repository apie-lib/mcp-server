<?php
namespace Apie\McpServer\SchemaFilter;

use cebe\openapi\spec\Schema;

class GeminiFilter implements SchemaFilterInterface
{
    private const ALLOWED_FIELD_NAMES = [
        'required',
        'title',
        'description',
        'nullable',
        'minItems',
        'maxItems',
        'minProperties',
        'maxProperties',
        'minLength',
        'maxLength',
        'pattern',
        'example',
        'default',
        'minimum',
        'maximum'
    ];

    public function filter(array|Schema|\stdClass $property): array
    {
        if ($property instanceof Schema) {
            $property = (array) $property->getSerializableData();
        }
        if ($property instanceof \stdClass) {
            $property = (array) $property;
        }
        $filtered = [
            'type' => $property['type'] ?? 'object',
        ];
        foreach (self::ALLOWED_FIELD_NAMES as $fieldName) {
            if (isset($property[$fieldName])) {
                $filtered[$fieldName] = $property[$fieldName];
            }
        }
        // Gemini API only supports date-time and enum as formats and fail with 400 bad request otherwise.
        if (isset($property['format']) && $property['format'] === 'date-time') {
            $filtered['format'] = 'date-time';
        }
        if (isset($property['enum'])) {
            $filtered['enum'] = $property['enum'];
            $filtered['format'] = 'enum';
        }

        if ($filtered['type'] === 'object') {
            $filtered['properties'] = [];
            foreach ($property['properties'] ?? [] as $key => $subProperty) {
                $filtered['properties'][$key] = $this->filter($subProperty);
            }
            if (empty($filtered['properties'])) {
                unset($filtered['properties']);
            }
        }
        if ($filtered['type'] === 'array' && isset($property['items'])) {
            $filtered['items'] = $this->filter($property['items'] ?? []);
        }
        if (isset($property['anyOf'])) {
            $filtered['anyOf'] = [];
            foreach ($property['anyOf'] as $key => $subProperty) {
                $filtered['anyOf'][$key] = $this->filter($subProperty);
            }
        } elseif (isset($property['oneOf'])) {
            $filtered['anyOf'] = [];
            foreach ($property['oneOf'] as $key => $subProperty) {
                $filtered['anyOf'][$key] = $this->filter($subProperty);
            }
        } elseif (isset($property['allOf'])) {
            $filtered['anyOf'] = [];
            foreach ($property['allOf'] as $key => $subProperty) {
                $filtered['anyOf'][$key] = $this->filter($subProperty);
            }
        }

        return $filtered;
    }
}
