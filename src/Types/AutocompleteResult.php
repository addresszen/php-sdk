<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Types;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;

/**
 * AutocompleteResponseResult
 *
 * @phpstan-import-type AddressSuggestionArray from AddressSuggestion
 * @phpstan-type AutocompleteResultArray array{hits: list<AddressSuggestionArray>}
 *
 * @implements ResponseContract<AutocompleteResultArray>
 */
final class AutocompleteResult implements ResponseContract
{
    /** @use ArrayAccessible<AutocompleteResultArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var list<AddressSuggestion>
         */
        public readonly mixed $hits,
    ) {}

    /**
     * @param  AutocompleteResultArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            hits: self::map($attributes['hits'] ?? [], static fn ($item) => self::object($item, AddressSuggestion::from(...))),
        );
    }

    public function toArray(): array
    {
        return [
            'hits' => self::exportList($this->hits),
        ];
    }
}
