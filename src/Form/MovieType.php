<?php

namespace App\Form;

use App\Entity\Director;
use App\Entity\Movie;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\Form\Extension\Core\Type\TextType;
use Symfony\Component\OptionsResolver\OptionsResolver;

class MovieType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('title', TextType::class, [
                'label' => 'Titre du film',
            ])
            ->add('synopsis', TextType::class, [
                'label' => 'Synopsis',
            ])
            ->add('releaseYear', TextType::class, [
                'label' => 'Année de sortie',
            ])
            ->add('genre', TextType::class, [
                'label' => 'Genre',
            ])
            ->add('director', EntityType::class, [
                'class' => Director::class,
                'choice_label' => 'lastName',
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Movie::class,
        ]);
    }
}
