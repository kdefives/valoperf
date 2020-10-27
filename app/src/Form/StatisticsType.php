<?php

namespace App\Form;

use App\Model\Statistics;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\Extension\Core\Type\TextareaType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class StatisticsType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('username', null, [
                'required'   => true,
                'attr' => [
                    'placeholder' => 'G2Mixwell#1234'
                ]
            ])
            ->add('region', ChoiceType::class, [
                'choices' => Statistics::REGIONS
            ])
            ->add('searchTimeline', ChoiceType::class, [
                'choices' => Statistics::SEARCH_TIMELINE
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Show statistics'
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => Statistics::class,
        ]);
    }
}
