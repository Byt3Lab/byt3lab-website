<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class Hero extends Composer
{
    protected static $views = ['sections.hero'];

    public function with()
    {
        return [
            'slides' => $this->slides(),
        ];
    }

    private function slides(): array
    {
        $raw = [
            [
                'subtitle' => 'Révolution Technologique',
                'title'    => 'Bâtir la première puissance technologique africaine',
                'text'     => "Nous transformons le potentiel de notre continent en créant des richesses durables grâce à l'informatique, l'intelligence artificielle et l'ingénierie logicielle.",
                'image'    => 'https://images.unsplash.com/photo-1526374965328-7f61d4dc18c5?q=80&w=1920',
                'overlay'  => 'rgba(0,0,0,0.55)',
                'cta'      => ['text' => 'Rejoindre la révolution', 'url' => 'contact'],
            ],
            [
                'subtitle' => 'Ingénierie Logicielle',
                'title'    => 'Des solutions sur mesure pour nos entreprises',
                'text'     => 'Du site web professionnel aux applications mobiles complexes, nous concevons des outils numériques adaptés aux réalités africaines pour stimuler la croissance locale.',
                'image'    => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1920',
                'overlay'  => 'rgba(0,0,0,0.6)',
                'cta'      => ['text' => 'Découvrir nos solutions', 'url' => 'services'],
            ],
            [
                'subtitle' => 'Formation & Incubation',
                'title'    => 'Propulser la prochaine génération de talents',
                'text'     => "Des compétences 100% pratiques et adaptées aux exigences du marché. Nous formons et incubons les entrepreneurs qui façonneront l'Afrique de demain.",
                'image'    => 'https://images.unsplash.com/photo-1531482615713-2afd69097998?q=80&w=1920',
                'overlay'  => 'rgba(0,0,0,0.6)',
                'cta'      => ['text' => 'Se former avec nous', 'url' => 'formations'],
            ],
        ];

        // Calcul du background-image complet pour chaque slide
        return array_map(function (array $slide) {
            $slide['background'] = "linear-gradient({$slide['overlay']}, {$slide['overlay']}), url('{$slide['image']}')";
            return $slide;
        }, $raw);
    }
}
