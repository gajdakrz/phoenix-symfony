<?php

declare(strict_types=1);

namespace App\Form;

use App\Client\PhoenixApi\Dto\UserDetailsRequestDto;
use App\Enum\Gender;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
use Symfony\Component\Form\Extension\Core\Type\EnumType;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class UserType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('firstName', TextType::class, [
                'label' => 'Imię',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('lastName', TextType::class, [
                'label' => 'Nazwisko',
                'attr' => ['class' => 'form-control'],
            ])
            ->add('birthdate', DateType::class, [
                'label' => 'Data urodzenia',
                'widget' => 'single_text',
                'attr' => ['class' => 'form-control flatpickr'],
            ])
            ->add('gender', EnumType::class, [
                'label' => 'Płeć',
                'class' => Gender::class,
                'choice_label' => fn(Gender $gender) => $gender->getLabel(),
                'placeholder' => 'Wybierz płeć',
                'attr' => ['class' => 'form-select'],
            ]);
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => UserDetailsRequestDto::class,
        ]);
    }
}
