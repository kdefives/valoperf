<?php

namespace App\Form;

use App\Form\Model\ShowStatisticsForm;
use DateTime;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ButtonType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\DateType;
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

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('searchStartAt', DateType::class, [
                'label' => 'stats.form.date.start_date',
                'widget' => 'single_text',
                'required' => true,
                'html5' => false,
                'data' => new DateTime('2020-01-01'),
                'format' => 'dd/MM/yyyy',
                'attr' => ['class' => 'js-datepicker' ,
                           'placeholder' => 'stats.form.date.placeholder',
                           'id' => 'dateStartAtId']
            ])
            ->add('searchEndAt', DateType::class, [
                'label' => 'stats.form.date.end_date',
                'widget' => 'single_text',
                'required' => true,
                'html5' => false,
                'data' => new DateTime('now'),
                'format' => 'dd/MM/yyyy',
                'attr' => ['class' => 'js-datepicker',
                           'placeholder' => 'stats.form.date.placeholder']
            ])
            ->add('queueId', ChoiceType::class, [
                'choices' => ShowStatisticsForm::QUEUE_ID,
                'label' => 'stats.form.queue_id'
            ])
            ->add('button_1week', ButtonType::class, [
                'label' => 'stats.form.button.1_week',
                'attr' => ['class' => 'btn btn-date btn-dark']
            ])
            ->add('button_1month', ButtonType::class, [
                'label' => 'stats.form.button.1_month',
                'attr' => ['class' => 'btn btn-date btn-dark']
            ])
            ->add('button_3month', ButtonType::class, [
                'label' => 'stats.form.button.3_months',
                'attr' => ['class' => 'btn btn-date btn-dark']
            ])
            ->add('button_all', ButtonType::class, [
                'label' => 'stats.form.button.all',
                'attr' => ['class' => 'btn btn-date btn-dark']
            ])
            ->add('save', SubmitType::class, [
                'label' => 'stats.form.show_stats.button',
                'attr' => ['class' => 'btn btn-light']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => ShowStatisticsForm::class,
        ]);
    }
}
