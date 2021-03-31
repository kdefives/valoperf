<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;

/**
 * Class FinderType
 * @package App\Form
 *
 * Form used to find your mates.
 */
class FinderType extends AbstractType
{

    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder->add('save', SubmitType::class,
            [
                'label' => 'finder.find_mates.button',
                'attr'  => ['class' => 'btn btn-secondary btn-dark']
            ])
        ;
    }
}
