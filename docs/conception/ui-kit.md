
# UI Kit — Blog des Lauréats

## 1. Identité visuelle

Le Blog des Lauréats est une plateforme de partage d'expériences,
de conseils et de connaissances entre les lauréats de SoliCode.

Le design doit être moderne, simple, professionnel et responsive.

## 2. Palette de couleurs

| Élément | Couleur | Classe Tailwind |
|---|---|---|
| Couleur principale | Indigo | `indigo-600` |
| Couleur principale hover | Indigo foncé | `indigo-700` |
| Fond principal | Blanc | `white` |
| Fond secondaire | Gris clair | `slate-50` |
| Texte principal | Gris foncé | `slate-900` |
| Texte secondaire | Gris | `slate-500` |
| Bordures | Gris clair | `slate-200` |

### Couleurs des catégories

| Catégorie | Couleur | Classe Tailwind |
|---|---|---|
| Conseils Carrière | Bleu | `blue-100 text-blue-700` |
| Tutoriels Laravel | Rouge | `red-100 text-red-700` |
| Insertion Professionnelle | Vert | `green-100 text-green-700` |
| Architecture & Bonnes Pratiques | Violet | `purple-100 text-purple-700` |

## 3. Typographie

| Élément | Classe Tailwind |
|---|---|
| Titre principal | `text-4xl font-bold` |
| Titre secondaire | `text-2xl font-semibold` |
| Titre de carte | `text-lg font-semibold` |
| Texte normal | `text-base` |
| Petit texte | `text-sm` |
| Texte secondaire | `text-sm text-slate-500` |

## 4. Boutons

### Bouton principal
`bg-indigo-600 text-white px-5 py-3 rounded-lg hover:bg-indigo-700 transition`

### Bouton secondaire
`border border-slate-300 text-slate-700 px-5 py-3 rounded-lg hover:bg-slate-50`

## 5. Badges

Les badges permettent d'identifier la catégorie d'un article.

Classe de base :

`px-3 py-1 rounded-full text-xs font-medium`

Chaque catégorie possède sa propre couleur.

## 6. Champ de recherche

Classes Tailwind :

`w-full border border-slate-300 rounded-lg px-4 py-3 focus:ring-2 focus:ring-indigo-500 focus:outline-none`

Le champ permet de rechercher un article par son titre ou son contenu.

## 7. Cartes d'articles

Chaque carte contient :
- Une image.
- Un badge de catégorie.
- Un titre.
- Une description.
- Le nom de l'auteur.
- La date de publication.
- Un lien pour lire l'article.

Classes Tailwind :

`bg-white rounded-xl border border-slate-200 shadow-sm hover:shadow-md transition overflow-hidden`

## 8. Navigation

La navigation contient :
- Logo du Blog des Lauréats.
- Champ de recherche.
- Liens Accueil et Articles.
- Bouton Espace Lauréat.

Classes Tailwind :

`flex items-center justify-between px-6 py-4 bg-white border-b border-slate-200`

## 9. Footer

Le pied de page contient :
- Nom du projet.
- Liens utiles.
- Informations sur SoliCode.
- Copyright.

Classes Tailwind :

`bg-slate-900 text-white py-10 px-6`

## 10. Responsive Design

Le site doit s'adapter aux différentes tailles d'écran.

- Mobile : une seule colonne.
- Tablette : deux colonnes.
- Ordinateur : trois colonnes.

Classes Tailwind :

`grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6`

## 11. Technologies utilisées

- HTML5 : structure de la page.
- Tailwind CSS : styles et responsive design.
- Alpine.js : interactions, filtres, recherche et modale.
