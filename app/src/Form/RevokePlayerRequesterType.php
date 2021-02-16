<?php


namespace App\Form;


use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Contracts\Translation\TranslatorInterface;

/**
 * Class RevokePlayerRequesterType
 * @package App\Form
 *
 * Form used to revoke to be a Player Requester
 */
class RevokePlayerRequesterType extends AbstractType
{

    /**
     * @var TranslatorInterface
     */
    private $translator;

    /**
     * RevokePlayerRequesterType constructor.
     * @param TranslatorInterface $translator
     */
    public function __construct(TranslatorInterface $translator)
    {
        $this->translator = $translator;
    }

    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('save', SubmitType::class, [
                'label' => $this->translator->trans('finder.display.player_requester.revoke.button'),
                'attr'  => ['class' => 'btn btn-secondary btn-dark']
            ])
        ;
    }
}