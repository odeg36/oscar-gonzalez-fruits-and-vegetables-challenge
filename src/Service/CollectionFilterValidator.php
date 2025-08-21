<?php

declare(strict_types=1);

namespace App\Service;

class CollectionFilterValidator
{
    private const ALLOWED_FILTERS = [
        'name', 'exactName', 'unit', 'minUnitValue', 'maxUnitValue',
    ];

    /**
     * Validates and maps raw query parameters to allowed filter array.
     * Throws \InvalidArgumentException for invalid filters or values.
     *
     * @return array Validated filter array
     */
    public function validate(array $queryParams): array
    {
        $filters = [];
        foreach (self::ALLOWED_FILTERS as $key) {
            if (array_key_exists($key, $queryParams) && null !== $queryParams[$key] && '' !== $queryParams[$key]) {
                $value = $queryParams[$key];
                switch ($key) {
                    case 'minUnitValue':
                    case 'maxUnitValue':
                        if (!is_numeric($value)) {
                            throw new \InvalidArgumentException("$key must be a number");
                        }
                        $filters[$key] = (float) $value;
                        break;
                    case 'unit':
                        if (!in_array($value, ['grams', 'kilograms'], true)) {
                            throw new \InvalidArgumentException('unit must be grams or kilograms');
                        }
                        $filters[$key] = $value;
                        break;
                    case 'name':
                    case 'exactName':
                        $filters[$key] = trim((string) $value);
                        break;
                }
            }
        }

        return $filters;
    }
}
