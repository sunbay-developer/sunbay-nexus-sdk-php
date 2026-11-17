<?php

declare(strict_types=1);

namespace Sunmi\Sunbay\Nexus\Model\Common;

/**
 * Billing or shipping address for online checkout (POST /v1/checkout/sale).
 *
 * @author Andy Li
 * @since 2026-01-28
 */
class CheckoutAddress
{
    public function __construct(
        ?string $address = null,
        ?string $city = null,
        ?string $state = null,
        ?string $postalCode = null,
        ?string $country = null
    ) {
        if ($address !== null) $this->setAddress($address);
        if ($city !== null) $this->setCity($city);
        if ($state !== null) $this->setState($state);
        if ($postalCode !== null) $this->setPostalCode($postalCode);
        if ($country !== null) $this->setCountry($country);
    }

    private ?string $address = null;
    private ?string $city = null;
    private ?string $state = null;
    private ?string $postalCode = null;
    private ?string $country = null;

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function setAddress(?string $address): self
    {
        $this->address = $address;
        return $this;
    }

    public function getCity(): ?string
    {
        return $this->city;
    }

    public function setCity(?string $city): self
    {
        $this->city = $city;
        return $this;
    }

    public function getState(): ?string
    {
        return $this->state;
    }

    public function setState(?string $state): self
    {
        $this->state = $state;
        return $this;
    }

    public function getPostalCode(): ?string
    {
        return $this->postalCode;
    }

    public function setPostalCode(?string $postalCode): self
    {
        $this->postalCode = $postalCode;
        return $this;
    }

    public function getCountry(): ?string
    {
        return $this->country;
    }

    public function setCountry(?string $country): self
    {
        $this->country = $country;
        return $this;
    }

    public static function builder(): CheckoutAddressBuilder
    {
        return new CheckoutAddressBuilder();
    }
}

class CheckoutAddressBuilder
{
    private CheckoutAddress $address;

    public function __construct()
    {
        $this->address = new CheckoutAddress();
    }

    public function address(?string $address): self
    {
        $this->address->setAddress($address);
        return $this;
    }

    public function city(?string $city): self
    {
        $this->address->setCity($city);
        return $this;
    }

    public function state(?string $state): self
    {
        $this->address->setState($state);
        return $this;
    }

    public function postalCode(?string $postalCode): self
    {
        $this->address->setPostalCode($postalCode);
        return $this;
    }

    public function country(?string $country): self
    {
        $this->address->setCountry($country);
        return $this;
    }

    public function build(): CheckoutAddress
    {
        return $this->address;
    }
}
