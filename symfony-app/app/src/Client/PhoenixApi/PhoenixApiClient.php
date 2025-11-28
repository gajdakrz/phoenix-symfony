<?php

declare(strict_types=1);

namespace App\Client\PhoenixApi;

use App\Client\PhoenixApi\Dto\UserDetailsRequestDto;
use App\Client\PhoenixApi\Dto\UserDetailsResponseDto;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\ServiceUnavailableHttpException;
use Symfony\Component\Serializer\SerializerInterface;
use Symfony\Contracts\HttpClient\Exception\TransportExceptionInterface;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Throwable;

readonly class PhoenixApiClient
{
    public function __construct(
        private string $url,
        private HttpClientInterface $httpClient,
        private SerializerInterface $serializer,
    ) {
    }

    /**
     * Pobiera listę wszystkich użytkowników
     *
     * @return UserDetailsResponseDto[]
     */
    public function getUsers(): array
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                'api/users',
                [
                    'base_uri' => $this->url,
                ]
            );

            if ($response->getStatusCode() !== Response::HTTP_OK) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Unexpected Phoenix Api response'
                );
            }

            /** @var UserDetailsResponseDto[] */
            return $this->serializer->deserialize(
                $response->getContent(),
                UserDetailsResponseDto::class . '[]',
                'json'
            );
        } catch (Throwable $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Phoenix Api error: ' . $exception->getMessage(),
                $exception
            );
        }
    }

    /**
     * Pobiera szczegóły pojedynczego użytkownika
     */
    public function getUser(int $id): UserDetailsResponseDto
    {
        try {
            $response = $this->httpClient->request(
                'GET',
                sprintf('api/users/%d', $id),
                [
                    'base_uri' => $this->url,
                ]
            );

            if ($response->getStatusCode() === Response::HTTP_NOT_FOUND) {
                throw new NotFoundHttpException(
                    sprintf('User with ID %d not found', $id)
                );
            }

            if ($response->getStatusCode() !== Response::HTTP_OK) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Unexpected Phoenix Api response'
                );
            }

            /** @var UserDetailsResponseDto */
            return $this->serializer->deserialize(
                $response->getContent(),
                UserDetailsResponseDto::class,
                'json'
            );
        } catch (NotFoundHttpException $exception) {
            throw $exception;
        } catch (Throwable $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Phoenix Api error: ' . $exception->getMessage(),
                $exception
            );
        }
    }

    /**
     * Tworzy nowego użytkownika
     */
    public function createUser(UserDetailsRequestDto $userDto): UserDetailsResponseDto
    {
        try {
            $jsonData = $this->serializer->serialize($userDto, 'json');
            $response = $this->httpClient->request(
                'POST',
                'api/users',
                [
                    'base_uri' => $this->url,
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'body' => $jsonData,
                ]
            );

            if ($response->getStatusCode() !== Response::HTTP_CREATED) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Failed to create user in Phoenix API'
                );
            }

            /** @var UserDetailsResponseDto */
            return $this->serializer->deserialize(
                $response->getContent(),
                UserDetailsResponseDto::class,
                'json'
            );
        } catch (TransportExceptionInterface $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Cannot connect to Phoenix API',
                $exception
            );
        } catch (Throwable $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Phoenix Api error: ' . $exception->getMessage(),
                $exception
            );
        }
    }

    /**
     * Aktualizuje istniejącego użytkownika
     */
    public function updateUser(int $id, UserDetailsRequestDto $userDto): UserDetailsResponseDto
    {
        try {
            $jsonData = $this->serializer->serialize($userDto, 'json');
            $response = $this->httpClient->request(
                'PUT',
                sprintf('api/users/%d', $id),
                [
                    'base_uri' => $this->url,
                    'headers' => [
                        'Content-Type' => 'application/json',
                    ],
                    'body' => $jsonData,
                ]
            );

            if ($response->getStatusCode() === Response::HTTP_NOT_FOUND) {
                throw new NotFoundHttpException(
                    sprintf('User with ID %d not found', $id)
                );
            }

            if ($response->getStatusCode() !== Response::HTTP_OK) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Failed to update user in Phoenix API'
                );
            }

            /** @var UserDetailsResponseDto */
            return $this->serializer->deserialize(
                $response->getContent(),
                UserDetailsResponseDto::class,
                'json'
            );
        } catch (NotFoundHttpException $exception) {
            throw $exception;
        } catch (TransportExceptionInterface $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Cannot connect to Phoenix API',
                $exception
            );
        } catch (Throwable $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Phoenix Api error: ' . $exception->getMessage(),
                $exception
            );
        }
    }

    /**
     * Usuwa użytkownika
     */
    public function deleteUser(int $id): void
    {
        try {
            $response = $this->httpClient->request(
                'DELETE',
                sprintf('api/users/%d', $id),
                [
                    'base_uri' => $this->url,
                ]
            );

            if ($response->getStatusCode() === Response::HTTP_NOT_FOUND) {
                throw new NotFoundHttpException(
                    sprintf('User with ID %d not found', $id)
                );
            }

            if (
                !in_array($response->getStatusCode(), [
                Response::HTTP_OK,
                Response::HTTP_NO_CONTENT,
                Response::HTTP_ACCEPTED
                ])
            ) {
                throw new ServiceUnavailableHttpException(
                    null,
                    'Failed to delete user in Phoenix API'
                );
            }
        } catch (NotFoundHttpException $exception) {
            throw $exception;
        } catch (TransportExceptionInterface $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Cannot connect to Phoenix API',
                $exception
            );
        } catch (Throwable $exception) {
            throw new ServiceUnavailableHttpException(
                null,
                'Phoenix Api error: ' . $exception->getMessage(),
                $exception
            );
        }
    }
}
