<?php

namespace App\Form;

use App\Entity\Order;
use Doctrine\ORM\EntityRepository;
use Symfony\Bridge\Doctrine\Form\Type\EntityType;
use Symfony\Component\Form\AbstractType;
use Symfony\Component\Form\Extension\Core\Type\SubmitType;
use Symfony\Component\Form\FormBuilderInterface;
use Symfony\Component\OptionsResolver\OptionsResolver;

class OrderType extends AbstractType
{
    public function buildForm(FormBuilderInterface $builder, array $options): void
    {
        $builder
            ->add('customer', EntityType::class, [
                'class' => \App\Entity\Customer::class,
                'choice_label' => 'name',
                'label' => 'Клиент',
                'required' => true,
            ])
            ->add('dishes', EntityType::class, [
                'class' => \App\Entity\Dish::class,
                'choice_label' => 'name',
                'label' => 'Блюда',
                'multiple' => true,
                'expanded' => true, // или можно оставить как select с multiple
            ])
            ->add('save', SubmitType::class, ['label' => 'Создать заказ'])
        ;
    }

    public function configureOptions(OptionsResolver $resolver): void
    {
        $resolver->setDefaults([
            'data_class' => Order::class,
        ]);
    }
}