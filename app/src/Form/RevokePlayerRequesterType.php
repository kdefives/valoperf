<?php


namespace App\Form;


use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * Class RevokePlayerRequesterType
 * @package App\Form
 *
 * Form used to revoke to be a Player Requester
 */
class RevokePlayerRequesterType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('save', SubmitType::class, [
                'label' => 'finder.display.player_requester.revoke.button',
                'attr'  => ['class' => 'btn btn-secondary btn-dark']
            ])
        ;
    }
}