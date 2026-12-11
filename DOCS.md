# docs

## Étape 1 — Hero slider

resources/views/sections/hero.blade.php + app/View/Composers/Hero.php. Le composer fournira les 3 slides (subtitle, title, text, image, CTA). Le module hero.js existe déjà dans resources/js/modules/hero.js et fonctionnera tel quel, puisque les classes c-hero, c-hero**slide, c-hero**nav-btn, c-hero\_\_dots sont déjà présentes dans le HTML porté.

## Étape 2 — Home complète

resources/views/front-page.blade.php assemblera dans l'ordre :

@include('sections.hero')

@include('sections.services-packages')

@include('sections.about-description')

@include('sections.about-tools')

@include('sections.portfolio')

@include('sections.team')

@include('sections.counter')

@include('sections.contact')

Chaque section sera un fichier Blade dans resources/views/sections/, avec son Composer si elle a besoin de données dynamiques (services, membres d'équipe, projets). Les sections purement visuelles (avec des SVG inline) peuvent être portées telles quelles.

## Étape 3 — Migration vers ACF

Une fois la home complète affichée avec ton design, on installe ACF Pro + log1x/acf-composer et on migre les données éditables (footer, coordonnées, réseaux sociaux, services, membres d'équipe) vers des champs administrables. C'est cette étape qui transforme ton site en template client réutilisable.

## Étape 4 — Script new-client.sh

Création d'un site client complet en 2 minutes (structure VPS, base, Nginx, dépôt, secrets).

Confirme-moi les trois vérifications (git log, rendu prod, commit du fix cache Acorn dans le workflow) et on attaque le hero slider tout de suite après.
