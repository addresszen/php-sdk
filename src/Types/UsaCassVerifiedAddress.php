<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Types;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;

/**
 * United States CASS Verified Address
 *
 * Address retrieved using CASS compliant address verification process
 *
 * @phpstan-type UsaCassVerifiedAddressArray array{address1: string, address2: string, address3: string, area_code: string, carrier_route: string, check_digit: string, city: string, city_abbreviation: string, congressional_district: string, country_code: string, county: string, day_light_savings: bool, delivery_point: string, dpv: 'Y'|'S'|'D'|'N'|'', dpv_cmra: 'Y'|'N'|'', dpv_footnotes: string, dpv_no_stat: 'Y'|'N'|'', dpv_vacant: 'Y'|'N'|'', elot: string, finance_number: string, fips_county_code: string, firm: string, footnotes: string, geo_coded: bool, lacs_indicator: 'L'|'', lacs_link_footnote: 'A'|'00'|'09'|'14'|'92'|'', lacs_link_indicator: 'Y'|'S'|'N'|'', latitude: string, longitude: string, parsed_pmb_designator: string, parsed_pmb_number: string, parsed_post_directional: string, parsed_pre_directional: string, parsed_primary_number: string, parsed_street_name: string, parsed_suffix: string, parsed_unit_designator: string, parsed_unit_number: string, rdi: string, record_type: 'C'|'F'|'G'|'H'|'M'|'P'|'R'|'S'|'U'|'', state: string, suite_link_footnote: ''|'00'|'A', time_zone: string, urbanization: string, zip_code: string}
 *
 * @implements ResponseContract<UsaCassVerifiedAddressArray>
 */
final class UsaCassVerifiedAddress implements ResponseContract
{
    /** @use ArrayAccessible<UsaCassVerifiedAddressArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * Primary delivery address
         *
         * @var string
         */
        public readonly mixed $address1,
        /**
         * Secondary address information
         *
         * @var string
         */
        public readonly mixed $address2,
        /**
         * Additional secondary address information
         *
         * @var string
         */
        public readonly mixed $address3,
        /**
         * Area code. Also known as Numbering Plan Area (NPA) https://en.wikipedia.org/wiki/List_of_North_American_Numbering_Plan_area_codes
         *
         * @var string
         */
        public readonly mixed $areaCode,
        /**
         * Data required to perform a Carrier Route sort
         *
         * @var string
         */
        public readonly mixed $carrierRoute,
        /**
         * Character following the 5-digit or 9-digit ZIP Code. Part of the 11-digit barcode
         *
         * @var string
         */
        public readonly mixed $checkDigit,
        /**
         * City name
         *
         * @var string
         */
        public readonly mixed $city,
        /**
         * City Abbreviation. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $cityAbbreviation,
        /**
         * Identifies the Congressional District. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $congressionalDistrict,
        /**
         * ISO 3166 country code. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $countryCode,
        /**
         * Name of the county
         *
         * @var string
         */
        public readonly mixed $county,
        /**
         * Daylight saving time indicator
         *
         * @var bool
         */
        public readonly mixed $dayLightSavings,
        /**
         * Last 2 digits of the primary street address number or Post Office box
         *
         * @var string
         */
        public readonly mixed $deliveryPoint,
        /**
         * Delivery Point Validation (DPV) Confirmation code.
         *
         * @var 'Y'|'S'|'D'|'N'|''
         */
        public readonly mixed $dpv,
        /**
         * Delivery Point Validation (DPV) CMRA code.
         *
         * @var 'Y'|'N'|''
         */
        public readonly mixed $dpvCmra,
        /**
         * Delivery Point Validation (DPV) Footnotes. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $dpvFootnotes,
        /**
         * Delivery Point Validation (DPV) NoStat code.
         *
         * @var 'Y'|'N'|''
         */
        public readonly mixed $dpvNoStat,
        /**
         * Delivery Point Validation (DPV) Vacant code.
         *
         * @var 'Y'|'N'|''
         */
        public readonly mixed $dpvVacant,
        /**
         * Enhanced Line of Travel. For arranging records in the order that a route is served by a carrier. eLOT sequencing, when combined with Carrier Route codes, may allow Enhanced Carrier Route (ECR) discounts to be claimed.
         *
         * @var string
         */
        public readonly mixed $elot,
        /**
         * Internal accounting number used by the USPS® when Post Offices or ZIP Codes are discontinued and reassigned. The finance number reflects the geographic grouping of ZIP + 4 areas in which these changes can be made.
         *
         * @var string
         */
        public readonly mixed $financeNumber,
        /**
         * Federal Information Processing Standard code for a county. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $fipsCountyCode,
        /**
         * Company name in a business address
         *
         * @var string
         */
        public readonly mixed $firm,
        /**
         * Letter codes returned by ZIP+4 encoding. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $footnotes,
        /**
         * Indicates whether the address was geo-coded
         *
         * @var bool
         */
        public readonly mixed $geoCoded,
        /**
         * Indicates whether a record may benefit from LACS processing.
         *
         * @var 'L'|''
         */
        public readonly mixed $lacsIndicator,
        /**
         * LACSLink Footnote. Return Code returned by the LACSLink process when an accurate address match could not be made. These codes help identify the type of move and the type of deficiency in the record which prevents a match. Possible values: - 'A' Address matched - '00' No match - '09' The input record matched to a record in the master file, but the old address is a highrise default - '14' The input record matched to a record in the master file. The new address could not be converted to a deliverable address - '92' LACSLink Record: Secondary Number Dropped from Input Address - The input record matched to a master file record, but the input address had a secondary number and the master file record did not. The record is a ZIP + 4 street level or high-rise match - '' Address not submitted to LACSLink lookup
         *
         * @var 'A'|'00'|'09'|'14'|'92'|''
         */
        public readonly mixed $lacsLinkFootnote,
        /**
         * LACSLink Indicator. Indicates whether the input address matched a record in the LACSLink database.
         *
         * @var 'Y'|'S'|'N'|''
         */
        public readonly mixed $lacsLinkIndicator,
        /**
         * Latitude of the encoded address. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $latitude,
        /**
         * Longitude of the encoded address. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $longitude,
        /**
         * Information if a Private Mail Box (PMB) is found in an address. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedPmbDesignator,
        /**
         * Private Mail Box (PMB) number, if one is found in an address. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedPmbNumber,
        /**
         * Notation following the street name indicating street direction. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedPostDirectional,
        /**
         * Notation preceding the street name indicating street direction. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedPreDirectional,
        /**
         * Number preceding the street name. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedPrimaryNumber,
        /**
         * Street name. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedStreetName,
        /**
         * Part of the delivery address line following the street name. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedSuffix,
        /**
         * Identification of the secondary address unit. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedUnitDesignator,
        /**
         * Apartment or suite number. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $parsedUnitNumber,
        /**
         * Residential Delivery Indicator (RDI). Indicates whether USPS classifies the delivery point as residential. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $rdi,
        /**
         * Type of address record.
         *
         * @var 'C'|'F'|'G'|'H'|'M'|'P'|'R'|'S'|'U'|''
         */
        public readonly mixed $recordType,
        /**
         * Standard two-letter state abbreviation
         *
         * @var string
         */
        public readonly mixed $state,
        /**
         * Results of the SuiteLink lookup.
         *
         * @var ''|'00'|'A'
         */
        public readonly mixed $suiteLinkFootnote,
        /**
         * Time zone. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $timeZone,
        /**
         * Urban name required in the address of all mail being delivered to Puerto Rico. Empty string if not present
         *
         * @var string
         */
        public readonly mixed $urbanization,
        /**
         * 5-digit ZIP Code and the four additional digits
         *
         * @var string
         */
        public readonly mixed $zipCode,
    ) {}

    /**
     * @param  UsaCassVerifiedAddressArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            address1: self::string($attributes['address1'] ?? null),
            address2: self::string($attributes['address2'] ?? null),
            address3: self::string($attributes['address3'] ?? null),
            areaCode: self::string($attributes['area_code'] ?? null),
            carrierRoute: self::string($attributes['carrier_route'] ?? null),
            checkDigit: self::string($attributes['check_digit'] ?? null),
            city: self::string($attributes['city'] ?? null),
            cityAbbreviation: self::string($attributes['city_abbreviation'] ?? null),
            congressionalDistrict: self::string($attributes['congressional_district'] ?? null),
            countryCode: self::string($attributes['country_code'] ?? null),
            county: self::string($attributes['county'] ?? null),
            dayLightSavings: $attributes['day_light_savings'] ?? null,
            deliveryPoint: self::string($attributes['delivery_point'] ?? null),
            dpv: $attributes['dpv'] ?? null,
            dpvCmra: $attributes['dpv_cmra'] ?? null,
            dpvFootnotes: self::string($attributes['dpv_footnotes'] ?? null),
            dpvNoStat: $attributes['dpv_no_stat'] ?? null,
            dpvVacant: $attributes['dpv_vacant'] ?? null,
            elot: self::string($attributes['elot'] ?? null),
            financeNumber: self::string($attributes['finance_number'] ?? null),
            fipsCountyCode: self::string($attributes['fips_county_code'] ?? null),
            firm: self::string($attributes['firm'] ?? null),
            footnotes: self::string($attributes['footnotes'] ?? null),
            geoCoded: $attributes['geo_coded'] ?? null,
            lacsIndicator: $attributes['lacs_indicator'] ?? null,
            lacsLinkFootnote: $attributes['lacs_link_footnote'] ?? null,
            lacsLinkIndicator: $attributes['lacs_link_indicator'] ?? null,
            latitude: self::string($attributes['latitude'] ?? null),
            longitude: self::string($attributes['longitude'] ?? null),
            parsedPmbDesignator: self::string($attributes['parsed_pmb_designator'] ?? null),
            parsedPmbNumber: self::string($attributes['parsed_pmb_number'] ?? null),
            parsedPostDirectional: self::string($attributes['parsed_post_directional'] ?? null),
            parsedPreDirectional: self::string($attributes['parsed_pre_directional'] ?? null),
            parsedPrimaryNumber: self::string($attributes['parsed_primary_number'] ?? null),
            parsedStreetName: self::string($attributes['parsed_street_name'] ?? null),
            parsedSuffix: self::string($attributes['parsed_suffix'] ?? null),
            parsedUnitDesignator: self::string($attributes['parsed_unit_designator'] ?? null),
            parsedUnitNumber: self::string($attributes['parsed_unit_number'] ?? null),
            rdi: self::string($attributes['rdi'] ?? null),
            recordType: $attributes['record_type'] ?? null,
            state: self::string($attributes['state'] ?? null),
            suiteLinkFootnote: $attributes['suite_link_footnote'] ?? null,
            timeZone: self::string($attributes['time_zone'] ?? null),
            urbanization: self::string($attributes['urbanization'] ?? null),
            zipCode: self::string($attributes['zip_code'] ?? null),
        );
    }

    public function toArray(): array
    {
        return [
            'address1' => $this->address1,
            'address2' => $this->address2,
            'address3' => $this->address3,
            'area_code' => $this->areaCode,
            'carrier_route' => $this->carrierRoute,
            'check_digit' => $this->checkDigit,
            'city' => $this->city,
            'city_abbreviation' => $this->cityAbbreviation,
            'congressional_district' => $this->congressionalDistrict,
            'country_code' => $this->countryCode,
            'county' => $this->county,
            'day_light_savings' => $this->dayLightSavings,
            'delivery_point' => $this->deliveryPoint,
            'dpv' => $this->dpv,
            'dpv_cmra' => $this->dpvCmra,
            'dpv_footnotes' => $this->dpvFootnotes,
            'dpv_no_stat' => $this->dpvNoStat,
            'dpv_vacant' => $this->dpvVacant,
            'elot' => $this->elot,
            'finance_number' => $this->financeNumber,
            'fips_county_code' => $this->fipsCountyCode,
            'firm' => $this->firm,
            'footnotes' => $this->footnotes,
            'geo_coded' => $this->geoCoded,
            'lacs_indicator' => $this->lacsIndicator,
            'lacs_link_footnote' => $this->lacsLinkFootnote,
            'lacs_link_indicator' => $this->lacsLinkIndicator,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'parsed_pmb_designator' => $this->parsedPmbDesignator,
            'parsed_pmb_number' => $this->parsedPmbNumber,
            'parsed_post_directional' => $this->parsedPostDirectional,
            'parsed_pre_directional' => $this->parsedPreDirectional,
            'parsed_primary_number' => $this->parsedPrimaryNumber,
            'parsed_street_name' => $this->parsedStreetName,
            'parsed_suffix' => $this->parsedSuffix,
            'parsed_unit_designator' => $this->parsedUnitDesignator,
            'parsed_unit_number' => $this->parsedUnitNumber,
            'rdi' => $this->rdi,
            'record_type' => $this->recordType,
            'state' => $this->state,
            'suite_link_footnote' => $this->suiteLinkFootnote,
            'time_zone' => $this->timeZone,
            'urbanization' => $this->urbanization,
            'zip_code' => $this->zipCode,
        ];
    }
}
