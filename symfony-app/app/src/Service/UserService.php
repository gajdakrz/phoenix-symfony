<?php

declare(strict_types=1);

namespace App\Service;

use App\Client\PhoenixApi\Dto\UserDetailsRequestDto;
use App\Client\PhoenixApi\Dto\UserDetailsResponseDto;
use App\Client\PhoenixApi\PhoenixApiClient;
use App\Dto\UserFilterDto;
use DateTime;
use DateTimeImmutable;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Validator\ConstraintViolationListInterface;

class UserService
{
    public function __construct(
        private readonly PhoenixApiClient $phoenixApiClient,
    ) {
    }

    /**
     * @return UserDetailsResponseDto[]
     */
    public function getAllUsers(): array
    {
        return $this->phoenixApiClient->getUsers();
    }

    /**
     * @param UserFilterDto $filter
     * @return UserDetailsResponseDto[]
     */
    public function getAllUsersFiltered(UserFilterDto $filter): array
    {
        $users = $this->phoenixApiClient->getUsers();

        if ($filter->getFirstName()) {
            $users = array_filter($users, fn($u) => stripos($u->getFirstName(), $filter->getFirstName()) !== false);
        }

        if ($filter->getLastName()) {
            $users = array_filter($users, fn($u) => stripos($u->getLastName(), $filter->getLastName()) !== false);
        }

        if ($filter->getGender()) {
            $users = array_filter($users, fn($u) => $u->getGender()?->value === $filter->getGender());
        }

        if ($filter->getBirthdateFrom()) {
            $from = new DateTimeImmutable($filter->getBirthdateFrom());
            $users = array_filter($users, fn($u) => $u->getBirthdate() !== null && $u->getBirthdate() >= $from);
        }

        if ($filter->getBirthdateTo()) {
            $to = new DateTimeImmutable($filter->getBirthdateTo());
            $users = array_filter($users, fn($u) => $u->getBirthdate() !== null && $u->getBirthdate() <= $to);
        }

        if ($filter->getSortBy()) {
            usort($users, function ($a, $b) use ($filter) {
                $valA = $a->{$filter->getSortBy()} ?? '';
                $valB = $b->{$filter->getSortBy()} ?? '';
                $result = $valA <=> $valB;
                return $filter->getSortOrder() === 'asc' ? $result : -$result;
            });
        }

        return $users;
    }

    /**
     * @throws NotFoundHttpException
     */
    public function getUser(int $id): UserDetailsResponseDto
    {
        return $this->phoenixApiClient->getUser($id);
    }

    /**
     * @throws InvalidArgumentException gdy walidacja nie przejdzie
     * @throws RuntimeException gdy wystąpi błąd API
     */
    public function createUser(UserDetailsRequestDto $userDto): UserDetailsResponseDto
    {
        try {
            return $this->phoenixApiClient->createUser($userDto);
        } catch (\Exception $exception) {
            throw new RuntimeException(
                'Nie udało się utworzyć użytkownika: ' . $exception->getMessage(),
                0,
                $exception
            );
        }
    }

    /**
     * @throws InvalidArgumentException gdy walidacja nie przejdzie
     * @throws NotFoundHttpException gdy użytkownik nie istnieje
     * @throws RuntimeException gdy wystąpi błąd API
     */
    public function updateUser(int $id, UserDetailsRequestDto $userDto): UserDetailsResponseDto
    {
        try {
            return $this->phoenixApiClient->updateUser($id, $userDto);
        } catch (NotFoundHttpException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            throw new RuntimeException(
                'Nie udało się zaktualizować użytkownika: ' . $exception->getMessage(),
                0,
                $exception
            );
        }
    }

    /**
     * @throws NotFoundHttpException gdy użytkownik nie istnieje
     * @throws RuntimeException gdy wystąpi błąd API
     */
    public function deleteUser(int $id): void
    {
        try {
            $this->phoenixApiClient->deleteUser($id);
        } catch (NotFoundHttpException $exception) {
            throw $exception;
        } catch (\Exception $exception) {
            throw new RuntimeException(
                'Nie udało się usunąć użytkownika: ' . $exception->getMessage(),
                0,
                $exception
            );
        }
    }
}
