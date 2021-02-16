<?php

namespace App\Form;

use App\Form\Model\ShowStatisticsForm;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Class ShowStatisticsFormType
 * @package App\Form
 *
 * Form used to show statistics
 */
class ShowStatisticsFormType extends AbstractType
{

    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * ShowStatisticsFormType constructor.
     * @param TranslatorInterface $translator
     */
    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('searchPeriod', ChoiceType::class, [
                'choices' => ShowStatisticsForm::SEARCH_PERIOD,
                'label' => $this->translator->trans('stats.form.search_period')
            ])
            ->add('queueId', ChoiceType::class, [
                'choices' => ShowStatisticsForm::QUEUE_ID,
                'label' => $this->translator->trans('stats.form.queue_id')
            ])
            ->add('save', SubmitType::class, [
                'label' => $this->translator->trans('stats.form.show_stats.button'),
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
