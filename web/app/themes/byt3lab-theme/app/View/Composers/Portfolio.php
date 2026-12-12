<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Portfolio extends Composer
{
    protected static $views = ['sections.portfolio'];

    public function with()
    {
        return [
            'title'    => 'Notre Portfolio',
            'subtitle' => 'Découvrez les solutions technologiques et applications sur mesure développées par Byt3lab.',
            'projects' => $this->projects(),
        ];
    }

    private function projects(): array
    {
        return [
            [
                'id'               => 'suku-web',
                'title'            => 'SUKU — Plateforme Web',
                'longDescription'  => "SUKU est la plateforme de gestion scolaire de référence pour les établissements africains. Elle centralise les données administratives, le suivi des élèves et la gestion du courrier dans une interface unique, permettant aux équipes pédagogiques de se concentrer sur l'essentiel : la réussite des apprenants.",
                'image'            => 'https://images.unsplash.com/photo-1551288049-bebda4e38f71?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Application SUKU Web',
                'projectUrl'       => home_url('/projets/suku-web'),
            ],
            [
                'id'               => 'suku-mobile',
                'title'            => 'SUKU — Application Mobile',
                'longDescription'  => "L'application mobile SUKU permet aux parents et enseignants de suivre en temps réel les notes, absences et communications de l'établissement. Synchronisée avec la plateforme web, elle offre une expérience native fluide sur Android et iOS.",
                'image'            => 'https://images.unsplash.com/photo-1512941937669-90a1b58e7e9c?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Application Mobile SUKU',
                'projectUrl'       => home_url('/projets/suku-mobile'),
            ],
            [
                'id'               => 'suku-desktop',
                'title'            => 'SUKU — Application Desktop',
                'longDescription'  => "Version desktop autonome de SUKU, conçue pour les établissements à connectivité limitée. Elle fonctionne hors-ligne et synchronise les données dès qu'une connexion est disponible, garantissant une continuité de service totale.",
                'image'            => 'https://images.unsplash.com/photo-1531403009284-440f080d1e12?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Application Desktop SUKU',
                'projectUrl'       => home_url('/projets/suku-desktop'),
            ],
            [
                'id'               => 'archivage-cloud',
                'title'            => "Système d'Archivage & Cloud",
                'longDescription'  => "Infrastructure d'archivage cloud hautement sécurisée, avec chiffrement au repos et en transit. Conçue pour les entreprises exigeant une conservation documentaire à long terme conforme aux standards internationaux.",
                'image'            => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Infrastructure Cloud',
                'projectUrl'       => home_url('/projets/archivage-cloud'),
            ],
            [
                'id'               => 'modules-gestion',
                'title'            => 'Modules de Gestion Scolaire',
                'longDescription'  => "Ensemble de modules complémentaires à SUKU couvrant la facturation, la bibliothèque, le transport scolaire et la cantine. Chaque module s'active indépendamment selon les besoins de l'établissement.",
                'image'            => 'https://images.unsplash.com/photo-1434030216411-0b793f4b4173?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Outils de Gestion',
                'projectUrl'       => home_url('/projets/modules-gestion'),
            ],
            [
                'id'               => 'digitalisation-educative',
                'title'            => 'Digitalisation Éducative — Afrique',
                'longDescription'  => "Programme de digitalisation pour les établissements d'Afrique subsaharienne, incluant la formation des équipes, le déploiement de SUKU et un accompagnement sur 12 mois. Plus de 40 établissements équipés à ce jour.",
                'image'            => 'https://images.unsplash.com/photo-1516321318423-f06f85e504b3?q=80&w=1200&auto=format&fit=crop',
                'alt'              => 'Portail Éducatif',
                'projectUrl'       => home_url('/projets/digitalisation-educative'),
            ],
        ];
    }
}
