<?php

declare(strict_types=1);

namespace App\Controller;

use App\Client\PhoenixApi\Dto\UserDetailsRequestDto;
use App\Dto\UserFilterDto;
use App\Form\UserType;
use App\Service\UserService;
use InvalidArgumentException;
use RuntimeException;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\FormError;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/users')]
final class UserController extends AbstractController
{
    public function __construct(
        private readonly UserService $userService
    ) {
    }

    #[Route('/', name: 'app_user')]
    public function index(Request $request): Response
    {
        $filter = new UserFilterDto();
        $filter->setFirstName($request->query->get('first_name'));
        $filter->setLastName($request->query->get('last_name'));
        $filter->setGender($request->query->get('gender'));
        $filter->setBirthdateFrom($request->query->get('birthdate_from'));
        $filter->setBirthdateTo($request->query->get('birthdate_to'));
        $filter->setSortBy($request->query->get('sort_by'));
        $filter->setSortOrder($request->query->get('sort_order', 'asc'));

        $users = $this->userService->getAllUsersFiltered($filter);

        return $this->render('user/index.html.twig', [
            'users' => $users,
            'filter' => $filter,
        ]);
    }

    #[Route('/new', name: 'app_user_new', methods: ['GET', 'POST'])]
    public function new(Request $request): Response
    {
        $userDto = new UserDetailsRequestDto();
        $form = $this->createForm(UserType::class, $userDto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && !$form->isValid()) {
            $errors = $form->getErrors(true);

            /** @var FormError $error */
            foreach ($errors as $error) {
                $this->addFlash('danger', $error->getMessage());
            }

            return $this->redirectToRoute('app_user');
        }

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->userService->createUser($userDto);
                $this->addFlash('success', 'Użytkownik został dodany pomyślnie!');
            } catch (RuntimeException $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }
            return $this->redirectToRoute('app_user');
        }

        return $this->render('user/_modal.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{id}/edit', name: 'app_user_edit', methods: ['GET', 'POST'])]
    public function edit(Request $request, int $id): Response
    {
        try {
            $user = $this->userService->getUser($id);
        } catch (NotFoundHttpException) {
            throw $this->createNotFoundException('Użytkownik nie został znaleziony');
        }

        $userDto = new UserDetailsRequestDto();
        $userDto->setFirstName($user->getFirstName());
        $userDto->setLastName($user->getLastName());
        $userDto->setBirthdate($user->getBirthdate());
        $userDto->setGender($user->getGender());

        $form = $this->createForm(UserType::class, $userDto);
        $form->handleRequest($request);

        if ($form->isSubmitted() && !$form->isValid()) {
            $errors = $form->getErrors(true);

            /** @var FormError $error */
            foreach ($errors as $error) {
                $this->addFlash('danger', $error->getMessage());
            }

            return $this->redirectToRoute('app_user');
        }

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                $this->userService->updateUser($id, $userDto);
                $this->addFlash('success', 'Użytkownik został zaktualizowany pomyślnie!');
            } catch (InvalidArgumentException | RuntimeException $exception) {
                $this->addFlash('danger', $exception->getMessage());
            }

            return $this->redirectToRoute('app_user');
        }

        return $this->render('user/_modal.html.twig', [
            'form' => $form->createView(),
            'user' => $user,
        ]);
    }

    #[Route('/{id}/delete', name: 'app_user_delete', methods: ['POST'])]
    public function delete(int $id): Response
    {
        try {
            $this->userService->deleteUser($id);
            $this->addFlash('success', 'Użytkownik został usunięty pomyślnie!');
        } catch (NotFoundHttpException) {
            $this->addFlash('danger', 'Użytkownik nie został znaleziony');
        } catch (RuntimeException $exception) {
            $this->addFlash('danger', $exception->getMessage());
        }

        return $this->redirectToRoute('app_user');
    }
}
