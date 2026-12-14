<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Contracts;

use AddressZen\Params;
use AddressZen\Responses\ApiKeyDetailsResponse;
use AddressZen\Responses\ApiKeyResponse;
use AddressZen\Responses\ApiKeyUsageResponse;
use AddressZen\Responses\AutocompleteResponse;
use AddressZen\Responses\ConfigResponse;
use AddressZen\Responses\ConfigsResponse;
use AddressZen\Responses\DeleteConfigResponse;
use AddressZen\Responses\DeleteLicenseeResponse;
use AddressZen\Responses\EmailResponse;
use AddressZen\Responses\LicenseeResponse;
use AddressZen\Responses\LicenseesResponse;
use AddressZen\Responses\PhoneNumberResponse;
use AddressZen\Responses\PlaceResponse;
use AddressZen\Responses\ResolvePlaceResponse;
use AddressZen\Responses\UsaResolveAddressResponse;
use AddressZen\Responses\VerifyResponse;

/**
 * One method per API operation, named from its `operationId`.
 *
 * @phpstan-import-type UpdateKeyDetailsBody from Params
 * @phpstan-import-type KeyUsageParams from Params
 * @phpstan-import-type KeyLogsParams from Params
 * @phpstan-import-type AddressVerifyBody from Params
 * @phpstan-import-type AddressVerifyParams from Params
 * @phpstan-import-type FindAddressParams from Params
 * @phpstan-import-type RetrieveAddressParams from Params
 * @phpstan-import-type FindPlaceParams from Params
 * @phpstan-import-type ResolvePlaceParams from Params
 * @phpstan-import-type ListLicenseesParams from Params
 * @phpstan-import-type CreateLicenseeBody from Params
 * @phpstan-import-type UpdateLicenseeBody from Params
 * @phpstan-import-type CreateConfigBody from Params
 * @phpstan-import-type UpdateConfigBody from Params
 * @phpstan-import-type EmailValidationParams from Params
 * @phpstan-import-type PhoneNumberValidationParams from Params
 */
interface OperationsContract
{
    /**
     * Availability.
     *
     * Returns whether an API key can be used now, the search contexts it is licensed for and the context that best matches the caller's IP address. The response reports these as `available`, `contexts` and `context`.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/key-availability
     */
    public function keyAvailability(string $key): ApiKeyResponse;

    /**
     * Details.
     *
     * Returns private data on a key: remaining lookups, licensed datasets, usage limits, notification settings and the search contexts the key can serve.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/key-details
     */
    public function keyDetails(string $key): ApiKeyDetailsResponse;

    /**
     * Update Details.
     *
     * Updates a key's settings and returns its private details. Only the fields you send change. A key on an unlimited plan ignores changes to `datasets`, `daily_limit` and `monthly_limit`. Datasets set by your plan cannot be changed here: sending one with a different value returns a 400.
     *
     * Needs the Management Key.
     *
     * @param  UpdateKeyDetailsBody  $body
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/update-key-details
     */
    public function updateKeyDetails(string $key, array $body): ApiKeyDetailsResponse;

    /**
     * Usage Stats.
     *
     * Reports the number of lookups a key consumed over a date range, as a total and a daily breakdown.
     *
     * Needs the Management Key.
     *
     * @param  KeyUsageParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/key-usage
     */
    public function keyUsage(string $key, array $params = []): ApiKeyUsageResponse;

    /**
     * Logs (CSV).
     *
     * Returns a CSV of the charged lookups made on a key, one row per request.
     *
     * Needs the Management Key.
     *
     * @param  KeyLogsParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/key-logs
     */
    public function keyLogs(string $key, array $params = []): string;

    /**
     * Verify Address.
     *
     * Verifies an address against the USPS Coding Accuracy Support System (CASS) and returns it standardized and corrected.
     *
     * @param  AddressVerifyBody  $body
     * @param  AddressVerifyParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/address-verify
     */
    public function addressVerify(array $body, array $params = []): VerifyResponse;

    /**
     * Find Address.
     *
     * Returns address suggestions for a partial address, ranked by relevance. Use it to autofill an address form as the user types.
     *
     * @param  FindAddressParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/find-address
     */
    public function findAddress(array $params = []): AutocompleteResponse;

    /**
     * Retrieve Address.
     *
     * Returns the full address for an autocomplete suggestion id.
     *
     * @param  RetrieveAddressParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/retrieve-address
     */
    public function retrieveAddress(string $address, array $params = []): UsaResolveAddressResponse;

    /**
     * Find Place.
     *
     * Returns place suggestions for a query, ranked by relevance. Places cover countries, administrative areas at every level (such as states, counties and districts), capitals and towns that are the seat of an administrative area. Other towns and villages are not covered, nor are districts within a town or city: a county seat matches, a district inside it does not. Historical places are excluded.
     *
     * @param  FindPlaceParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/find-place
     */
    public function findPlace(array $params = []): PlaceResponse;

    /**
     * Resolve Place.
     *
     * Returns the full place for a place ID taken from a `/places` suggestion.
     *
     * @param  ResolvePlaceParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/resolve-place
     */
    public function resolvePlace(string $place, array $params = []): ResolvePlaceResponse;

    /**
     * List.
     *
     * Returns a key's licensees, oldest first, up to 100 per request. The list omits canceled licensees. The key must be enabled for sublicensing.
     *
     * Needs the Management Key.
     *
     * @param  ListLicenseesParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/list-licensees
     */
    public function listLicensees(string $key, array $params = []): LicenseesResponse;

    /**
     * Create.
     *
     * Creates a licensee on a key and returns it with its generated `sl_` key. The key must be enabled for sublicensing.
     *
     * Needs the Management Key.
     *
     * @param  CreateLicenseeBody  $body
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/create-licensee
     */
    public function createLicensee(string $key, array $body): LicenseeResponse;

    /**
     * Retrieve.
     *
     * Returns a licensee by its `sl_` key. A canceled or unknown licensee returns `404`.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/retrieve-licensee
     */
    public function retrieveLicensee(string $key, string $licensee): LicenseeResponse;

    /**
     * Cancel.
     *
     * Cancels a licensee. Its key stops working and it drops out of the licensee list. Contact us to reverse it.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/delete-licensee
     */
    public function deleteLicensee(string $key, string $licensee): DeleteLicenseeResponse;

    /**
     * Update.
     *
     * Updates a licensee's address, ZIP or postal code, allowed URLs and daily limit. Returns the updated licensee. The name is fixed at creation.
     *
     * Needs the Management Key.
     *
     * @param  UpdateLicenseeBody  $body
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/update-licensee
     */
    public function updateLicensee(string $key, string $licensee, array $body): LicenseeResponse;

    /**
     * Regenerate Key.
     *
     * Regenerates a licensee's key and returns the licensee with the new key. The previous key stops working immediately, so update any integration that uses it.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/regenerate-licensee-key
     */
    public function regenerateLicenseeKey(string $key, string $licensee): LicenseeResponse;

    /**
     * List.
     *
     * Returns every configuration stored against a key, oldest first.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/list-configs
     */
    public function listConfigs(string $key): ConfigsResponse;

    /**
     * Create.
     *
     * Creates a named configuration on a key and returns it.
     *
     * Needs the Management Key.
     *
     * @param  CreateConfigBody  $body
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/create-config
     */
    public function createConfig(string $key, array $body): ConfigResponse;

    /**
     * Retrieve.
     *
     * Returns a configuration by name. This request needs no Management Key, so a browser integration can read its own configuration at runtime.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/retrieve-config
     */
    public function retrieveConfig(string $key, string $config): ConfigResponse;

    /**
     * Delete.
     *
     * Permanently deletes a configuration object.
     *
     * Needs the Management Key.
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/delete-config
     */
    public function deleteConfig(string $key, string $config): DeleteConfigResponse;

    /**
     * Update.
     *
     * Replaces a configuration's payload and returns the updated configuration. The name is fixed at creation.
     *
     * Needs the Management Key.
     *
     * @param  UpdateConfigBody  $body
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/update-config
     */
    public function updateConfig(string $key, string $config, array $body): ConfigResponse;

    /**
     * Email Validation.
     *
     * Validates an email address and reports whether it is deliverable.
     *
     * @param  EmailValidationParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/email-validation
     */
    public function emailValidation(array $params): EmailResponse;

    /**
     * Phone Number Validation.
     *
     * Validates a phone number and returns its country, its national and international formats and the network it was originally assigned to.
     *
     * @param  PhoneNumberValidationParams  $params
     *
     * @see https://docs.addresszen.com/docs/sdks/php/endpoints/phone-number-validation
     */
    public function phoneNumberValidation(array $params): PhoneNumberResponse;
}
