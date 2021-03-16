<?php

namespace App\Form;

use App\Entity\Player;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\CheckboxType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class SettingsPlayerType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('hasPublicStats', CheckboxType::class, [
                'label'    => 'settings.form.public_stats_check.label',
                'required' => false,
                'attr' => ['class' => 'checkbox']
            ])
            ->add('save', SubmitType::class, [
                'label' => 'settings.form.update_settings.button',
                'disabled' => "disabled",
                'attr'  => ['class' => 'btn btn-secondary btn-dark btn-submit']
            ])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Player::class,
        ]);
    }
}
