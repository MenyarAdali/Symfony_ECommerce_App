<?php

namespace App\Controller;

use App\Entity\Livre;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;
use EasyCorp\Bundle\EasyAdminBundle\Field\NumberField;
use EasyCorp\Bundle\EasyAdminBundle\Field\DateField;
use EasyCorp\Bundle\EasyAdminBundle\Field\AssociationField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;

class LivreCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Livre::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('titre', 'Titre'),
            TextField::new('isbn', 'ISBN'),
            NumberField::new('prix', 'Prix'),
            NumberField::new('quantity', 'Quantité'),
            DateField::new('datepub', 'Date Publication'),
            ImageField::new('imageName', 'Image')
                ->setBasePath('/img')
                ->setUploadDir('public/img')
                ->setUploadedFileNamePattern('[randomhash].[extension]')
                ->setRequired(false),
            AssociationField::new('categorie', 'Catégorie'),
            AssociationField::new('editeur', 'Éditeur'),
            AssociationField::new('auteurs', 'Auteurs'),
        ];
    }
}