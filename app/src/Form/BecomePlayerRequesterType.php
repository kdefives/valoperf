<?php


namespace App\Form;


use App\Model\PlayerRequester;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

/**
 * Class BecomePlayerRequesterType
 * @package App\Form
 *
 * Form used to become a Player Requester
 */
class BecomePlayerRequesterType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options)
    {
        $builder
            ->add('mail')
            ->add('mailConfirmation')
            ->add('save', SubmitType::class, [
                'label' => 'Become a Player Requester »',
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