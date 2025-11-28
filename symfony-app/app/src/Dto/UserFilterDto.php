<?php

declare(strict_types=1);

namespace App\Dto;

class UserFilterDto
{
    private ?string $firstName = null;
    private ?string $lastName = null;
    private ?string $gender = null;
    private ?string $birthdateFrom = null;
    private ?string $birthdateTo = null;
    private ?string $sortBy = null;
    private string $sortOrder = 'asc';

    public function getFirstName(): ?string
    {
        return $this->firstName;
    }

    public function setFirstName(?string $firstName): void
    {
        $this->firstName = $firstName;
    }

    public function getLastName(): ?string
    {
        return $this->lastName;
    }

    public function setLastName(?string $lastName): void
    {
        $this->lastName = $lastName;
    }

    public function getGender(): ?string
    {
        return $this->gender;
    }

    public function setGender(?string $gender): void
    {
        $this->gender = $gender;
    }

    public function getBirthdateFrom(): ?string
    {
        return $this->birthdateFrom;
    }

    public function setBirthdateFrom(?string $birthdateFrom): void
    {
        $this->birthdateFrom = $birthdateFrom;
    }

    public function getBirthdateTo(): ?string
    {
        return $this->birthdateTo;
    }

    public function setBirthdateTo(?string $birthdateTo): void
    {
        $this->birthdateTo = $birthdateTo;
    }

    public function getSortBy(): ?string
    {
        return $this->sortBy;
    }

    public function setSortBy(?string $sortBy): void
    {
        $this->sortBy = $sortBy;
    }

    public function getSortOrder(): string
    {
        return $this->sortOrder;
    }

    public function setSortOrder(string $sortOrder): void
    {
        $this->sortOrder = $sortOrder;
    }
}
