<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Types;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;

/**
 * No Address Match
 *
 * @phpstan-type UsaVerifyNoMatchArray array{query: string, query_city: string, query_state: string, query_zip_code: string, match: array<string, mixed>|null, count: 0, fit: 0, confidence: 0, match_information: string, address_line_one: '', address_line_two: '', city: '', state: '', zip_code: '', country_iso_2: ''}
 *
 * @implements ResponseContract<UsaVerifyNoMatchArray>
 */
final class UsaVerifyNoMatch implements ResponseContract
{
    /** @use ArrayAccessible<UsaVerifyNoMatchArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Originally submitted query
         *
         * @var string
         */
        public readonly mixed $query,
        /**
         * Originally submitted city
         *
         * @var string
         */
        public readonly mixed $queryCity,
        /**
         * Originally submitted state
         *
         * @var string
         */
        public readonly mixed $queryState,
        /**
         * Originally submitted zip_code
         *
         * @var string
         */
        public readonly mixed $queryZipCode,
        /**
         * Nearest matching address
         *
         * @var array<string, mixed>|null
         */
        public readonly mixed $match,
        /**
         * @var 0
         */
        public readonly mixed $count,
        /**
         * @var 0
         */
        public readonly mixed $fit,
        /**
         * @var 0
         */
        public readonly mixed $confidence,
        /**
         * Why the address could not be verified, for people to read. For example `Address not found`, `House number not valid for this street`, `Invalid city, state or ZIP code` or `Address could not be parsed`.
         *
         * @var string
         */
        public readonly mixed $matchInformation,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $addressLineOne,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $addressLineTwo,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $city,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $state,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $zipCode,
        /**
         * Empty if no match
         *
         * @var ''
         */
        public readonly mixed $countryIso2,
    ) {}

    /**
     * @param  UsaVerifyNoMatchArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            query: self::string($attributes['query'] ?? null),
            queryCity: self::string($attributes['query_city'] ?? null),
            queryState: self::string($attributes['query_state'] ?? null),
            queryZipCode: self::string($attributes['query_zip_code'] ?? null),
            match: $attributes['match'] ?? null,
            count: $attributes['count'] ?? null,
            fit: $attributes['fit'] ?? null,
            confidence: $attributes['confidence'] ?? null,
            matchInformation: self::string($attributes['match_information'] ?? null),
            addressLineOne: $attributes['address_line_one'] ?? null,
            addressLineTwo: $attributes['address_line_two'] ?? null,
            city: $attributes['city'] ?? null,
            state: $attributes['state'] ?? null,
            zipCode: $attributes['zip_code'] ?? null,
            countryIso2: $attributes['country_iso_2'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'query' => $this->query,
            'query_city' => $this->queryCity,
            'query_state' => $this->queryState,
            'query_zip_code' => $this->queryZipCode,
            'match' => $this->match,
            'count' => $this->count,
            'fit' => $this->fit,
            'confidence' => $this->confidence,
            'match_information' => $this->matchInformation,
            'address_line_one' => $this->addressLineOne,
            'address_line_two' => $this->addressLineTwo,
            'city' => $this->city,
            'state' => $this->state,
            'zip_code' => $this->zipCode,
            'country_iso_2' => $this->countryIso2,
        ];
    }
}
