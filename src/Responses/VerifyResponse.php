<?php

declare(strict_types=1);

/**
 * Generated from the OpenAPI spec. Do not edit.
 */

namespace AddressZen\Responses;

use AddressZen\Concerns\ArrayAccessible;
use AddressZen\Contracts\ResponseContract;
use AddressZen\Types\UsaVerifyMatch;
use AddressZen\Types\UsaVerifyNoMatch;

/**
 * Address Verify Response
 *
 * @phpstan-import-type UsaVerifyMatchArray from UsaVerifyMatch
 * @phpstan-import-type UsaVerifyNoMatchArray from UsaVerifyNoMatch
 * @phpstan-type VerifyResponseArray array{code: 2000, message: 'Success', result: UsaVerifyMatchArray|UsaVerifyNoMatchArray}
 *
 * @implements ResponseContract<VerifyResponseArray>
 */
final class VerifyResponse implements ResponseContract
{
    /** @use ArrayAccessible<VerifyResponseArray> */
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
         * @var UsaVerifyMatch|UsaVerifyNoMatch
         */
        public readonly mixed $result,
    ) {}

    /**
     * @param  VerifyResponseArray  $attributes
     */
    public static function from(array $attributes): self
    {
        return new self(
            code: $attributes['code'] ?? null,
            message: $attributes['message'] ?? null,
            result: self::object($attributes['result'] ?? null, self::hydrateResult(...)),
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

    /**
     * @param  UsaVerifyMatchArray|UsaVerifyNoMatchArray  $value
     */
    private static function hydrateResult(array $value): UsaVerifyMatch|UsaVerifyNoMatch
    {
        if (self::matches($value, ['match' => [null]], [])) {
            /** @var UsaVerifyNoMatchArray $variant */
            $variant = $value;

            return UsaVerifyNoMatch::from($variant);
        }

        /** @var UsaVerifyMatchArray $variant */
        $variant = $value;

        return UsaVerifyMatch::from($variant);
    }
}
