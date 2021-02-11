<?php

namespace App\Form;

use App\Form\Model\ShowStatisticsForm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Class ShowStatisticsFormType
 * @package App\Form
 *
 * Form used to show statistics
 */
class ShowStatisticsFormType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('searchPeriod', ChoiceType::class, [
                'choices' => ShowStatisticsForm::SEARCH_PERIOD
            ])
            ->add('queueId', ChoiceType::class, [
                'choices' => ShowStatisticsForm::QUEUE_ID
            ])
            ->add('save', SubmitType::class, [
                'label' => 'Show stats »',
                'attr' => ['class' => 'btn btn-light']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => ShowStatisticsForm::class,
        ]);
    }
}
