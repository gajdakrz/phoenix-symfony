<?php

declare(strict_types=1);

namespace App\Client\PhoenixApi\Dto;

use App\Enum\Gender;
use DateTimeImmutable;
use Symfony\Component\Serializer\Attribute\SerializedName;
use Symfony\Component\Validator\Constraints as Assert;

class UserDetailsRequestDto
{
    #[SerializedName('first_name')]
    #[Assert\NotBlank(message: 'Imię jest wymagane')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'Imię musi mieć co najmniej {{ limit }} znaki',
        maxMessage: 'Imię nie może być dłuższe niż {{ limit }} znaków'
    )]
    private ?string $firstName = null;

    #[SerializedName('last_name')]
    #[Assert\NotBlank(message: 'Nazwisko jest wymagane')]
    #[Assert\Length(
        min: 2,
        max: 100,
        minMessage: 'Nazwisko musi mieć co najmniej {{ limit }} znaki',
        maxMessage: 'Nazwisko nie może być dłuższe niż {{ limit }} znaków'
    )]
    private ?string $lastName = null;

    #[SerializedName('birthdate')]
    #[Assert\NotBlank(message: 'Data urodzenia jest wymagana')]
    #[Assert\LessThan(
        value: 'today',
        message: 'Data urodzenia musi być w przeszłości'
    )]
    #[Assert\GreaterThan(
        value: '-120 years',
        message: 'Data urodzenia jest nieprawidłowa'
    )]
    private ?DateTimeImmutable $birthdate = null;

    #[SerializedName('gender')]
    #[Assert\NotBlank(message: 'Płeć jest wymagana')]
    private ?Gender $gender = null;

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
}
