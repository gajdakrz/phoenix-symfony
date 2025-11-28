<?php

declare(strict_types=1);

namespace App\Client\PhoenixApi\Dto;

use App\Enum\Gender;
use DateTimeImmutable;
use Symfony\Component\Serializer\Attribute\SerializedName;

class UserDetailsResponseDto
{
    #[SerializedName('id')]
    private ?int $id = null;

    #[SerializedName('first_name')]
    public ?string $firstName = null;

    #[SerializedName('last_name')]
    public ?string $lastName = null;

    #[SerializedName('birthdate')]
    public ?DateTimeImmutable $birthdate = null;

    #[SerializedName('gender')]
    public ?Gender $gender = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function setId(?int $id): void
    {
        $this->id = $id;
    }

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

    public function getBirthdate(): ?DateTimeImmutable
    {
        return $this->birthdate;
    }

    public function setBirthdate(?DateTimeImmutable $birthdate): void
    {
        $this->birthdate = $birthdate;
    }

    public function getGender(): ?Gender
    {
        return $this->gender;
    }

    public function setGender(?Gender $gender): void
    {
        $this->gender = $gender;
    }

    public function getFullName(): string
    {
        return trim($this->firstName . ' ' . $this->lastName);
    }

    public function getAge(): ?int
    {
        if (!$this->birthdate) {
            return null;
        }

        return $this->birthdate->diff(new DateTimeImmutable())->y;
    }
}
