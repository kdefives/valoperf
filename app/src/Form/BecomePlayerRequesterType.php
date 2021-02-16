<?php


namespace App\Form;


use App\Model\PlayerRequester;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Class BecomePlayerRequesterType
 * @package App\Form
 *
 * Form used to become a Player Requester
 */
class BecomePlayerRequesterType extends AbstractType
{
    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * BecomePlayerRequesterType constructor.
     * @param TranslatorInterface $translator
     */
    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('mail')
            ->add('mailConfirmation')
            ->add('save', SubmitType::class, [
                'label' => $this->translator->trans('finder.display.player_requester.become.button'),
                'attr'  => ['class' => 'btn btn-secondary btn-dark']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver)
    {
        $resolver->setDefaults([
            'data_class' => PlayerRequester::class,
        ]);
    }

}