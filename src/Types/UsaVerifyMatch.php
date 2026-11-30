<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Types;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;

/**
 * Address Match
 *
 * @phpstan-import-type AddressArray from Address
 * @phpstan-import-type UsaCassVerifiedAddressArray from UsaCassVerifiedAddress
 * @phpstan-type UsaVerifyMatchArray array{query: string, query_city: string, query_state: string, query_zip_code: string, match: UsaCassVerifiedAddressArray|AddressArray, count: int, fit: float|int, confidence: float|int, match_information: string, address_line_one: string, address_line_two: string, city: string, state: string, zip_code: string, country_iso_2: string}
 *
 * @implements ResponseContract<UsaVerifyMatchArray>
 */
final class UsaVerifyMatch implements ResponseContract
{
    /** @use ArrayAccessible<UsaVerifyMatchArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Submitted query
         *
         * @var string
         */
        public readonly mixed $query,
        /**
         * Submitted city
         *
         * @var string
         */
        public readonly mixed $queryCity,
        /**
         * Submitted state
         *
         * @var string
         */
        public readonly mixed $queryState,
        /**
         * Submitted zip_code
         *
         * @var string
         */
        public readonly mixed $queryZipCode,
        /**
         * Nearest matching address. A CASS verified address in the United States. Elsewhere, the address in the same format Retrieve Address returns, with the raw dataset record in `native`
         *
         * @var UsaCassVerifiedAddress|Address
         */
        public readonly mixed $match,
        /**
         * The number of addresses we matched to the input. We return the closest match by default.
         *
         * @var int
         */
        public readonly mixed $count,
        /**
         * A score represented as a number between 1 and 0. Fit compares the address elements present in your query against the matching address elements. It does not incorporate elements you have not presented in the score. A partial address (e.g. 123 Main St) will have a fit of 1 even though it is missing city and zip code. Its confidence score will be less than 1 however because it is missing some crucial elements.
         *
         * @var float
         */
        public readonly mixed $fit,
        /**
         * A confidence score represented as a number between 1 and 0. 1 indicates a full match. 0 indicates no complete matching elements.
         *
         * @var float
         */
        public readonly mixed $confidence,
        /**
         * Additional information about the match.
         *
         * @var string
         */
        public readonly mixed $matchInformation,
        /**
         * Primary delivery address
         *
         * @var string
         */
        public readonly mixed $addressLineOne,
        /**
         * Secondary address information
         *
         * @var string
         */
        public readonly mixed $addressLineTwo,
        /**
         * City name
         *
         * @var string
         */
        public readonly mixed $city,
        /**
         * State name
         *
         * @var string
         */
        public readonly mixed $state,
        /**
         * ZIP code
         *
         * @var string
         */
        public readonly mixed $zipCode,
        /**
         * 2-letter ISO country code
         *
         * @var string
         */
        public readonly mixed $countryIso2,
    ) {}

    /**
     * @param  UsaVerifyMatchArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            query: self::string($attributes['query'] ?? null),
            queryCity: self::string($attributes['query_city'] ?? null),
            queryState: self::string($attributes['query_state'] ?? null),
            queryZipCode: self::string($attributes['query_zip_code'] ?? null),
            match: self::object($attributes['match'] ?? null, self::hydrateMatch(...)),
            count: self::int($attributes['count'] ?? null),
            fit: self::float($attributes['fit'] ?? null),
            confidence: self::float($attributes['confidence'] ?? null),
            matchInformation: self::string($attributes['match_information'] ?? null),
            addressLineOne: self::string($attributes['address_line_one'] ?? null),
            addressLineTwo: self::string($attributes['address_line_two'] ?? null),
            city: self::string($attributes['city'] ?? null),
            state: self::string($attributes['state'] ?? null),
            zipCode: self::string($attributes['zip_code'] ?? null),
            countryIso2: self::string($attributes['country_iso_2'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'query' => $this->query,
            'query_city' => $this->queryCity,
            'query_state' => $this->queryState,
            'query_zip_code' => $this->queryZipCode,
            'match' => self::export($this->match),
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

    /**
     * @param  UsaCassVerifiedAddressArray|AddressArray  $value
     */
    private static function hydrateMatch(array $value): UsaCassVerifiedAddress|Address
    {
        if (self::matches($value, [], ['address1', 'address2', 'address3', 'area_code', 'carrier_route', 'check_digit', 'city', 'city_abbreviation', 'congressional_district', 'country_code', 'county', 'day_light_savings', 'delivery_point', 'dpv', 'dpv_cmra', 'dpv_footnotes', 'dpv_no_stat', 'dpv_vacant', 'elot', 'finance_number', 'fips_county_code', 'firm', 'footnotes', 'geo_coded', 'lacs_indicator', 'lacs_link_footnote', 'lacs_link_indicator', 'latitude', 'longitude', 'parsed_pmb_designator', 'parsed_pmb_number', 'parsed_post_directional', 'parsed_pre_directional', 'parsed_primary_number', 'parsed_street_name', 'parsed_suffix', 'parsed_unit_designator', 'parsed_unit_number', 'rdi', 'record_type', 'state', 'suite_link_footnote', 'time_zone', 'urbanization', 'zip_code'])) {
            /** @var UsaCassVerifiedAddressArray $variant */
            $variant = $value;

            return UsaCassVerifiedAddress::from($variant);
        }

        /** @var AddressArray $variant */
        $variant = $value;

        return Address::from($variant);
    }
}
