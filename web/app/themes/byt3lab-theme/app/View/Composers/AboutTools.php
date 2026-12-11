<?php

namespace App\View\Composers;

use Roots\Acorn\View\Composer;

class AboutTools extends Composer
{
    protected static $views = ['sections.about-tools'];

    public function with()
    {
        return [
            'subtitle' => 'Notre Écosystème',
            'title'    => [
                'before'    => 'Outils & ',
                'highlight' => 'Technologies',
            ],
            'tools'    => $this->tools(),
        ];
    }

    private function tools(): array
    {
        return [
            ['name' => 'Python',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/python/python-original.svg',         'alt' => 'Python BYT3LAB'],
            ['name' => 'JavaScript', 'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/javascript/javascript-original.svg', 'alt' => 'JavaScript BYT3LAB'],
            ['name' => 'Flutter',    'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/flutter/flutter-original.svg',       'alt' => 'Flutter Mobile'],
            ['name' => 'Figma',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/figma/figma-original.svg',           'alt' => 'Figma UI UX'],
            ['name' => 'SASS',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/sass/sass-original.svg',             'alt' => 'SASS Modulaire'],
            ['name' => 'Docker',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/docker/docker-original.svg',         'alt' => 'Docker Cloud IT'],
            ['name' => 'PHP',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/php/php-original.svg',               'alt' => 'PHP Development'],
            ['name' => 'Django',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/django/django-plain.svg',            'alt' => 'Django Framework'],
            ['name' => 'React JS',   'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/react/react-original.svg',           'alt' => 'React JS'],
            ['name' => 'Dart',       'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/dart/dart-original.svg',             'alt' => 'Dart Language'],
            ['name' => 'CSS',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/css3/css3-original.svg',             'alt' => 'CSS3 Design'],
            ['name' => 'Linux',      'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/linux/linux-original.svg',           'alt' => 'Linux OS'],
            ['name' => 'Git',        'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/git/git-original.svg',               'alt' => 'Git Version Control'],
            ['name' => 'GitHub',     'icon' => 'https://cdn.jsdelivr.net/gh/devicons/devicon/icons/github/github-original.svg',         'alt' => 'GitHub Platform'],
        ];
    }
}
