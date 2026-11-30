<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Responses;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;
use AddressZen\Types\Address;

/**
 * Address Retrieve Response
 *
 * @phpstan-import-type AddressArray from Address
 * @phpstan-type UsaResolveAddressResponseArray array{code: 2000, message: 'Success', result: AddressArray}
 *
 * @implements ResponseContract<UsaResolveAddressResponseArray>
 */
final class UsaResolveAddressResponse implements ResponseContract
{
    /** @use ArrayAccessible<UsaResolveAddressResponseArray> */
    use ArrayAccessible;

    private function __construct(
        /**
         * @var 2000
         */
        public readonly mixed $code,
        /**
         * @var 'Success'
         */
        public readonly mixed $message,
        /**
         * A single address.
         *
         * @var Address
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  UsaResolveAddressResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, Address::from(...)),
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'message' => $this->message,
            'result' => self::export($this->result),
        ];
    }
}
