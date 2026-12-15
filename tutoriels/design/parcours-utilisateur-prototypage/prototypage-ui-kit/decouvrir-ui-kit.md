# UI Kit — Projet Blog de Publication d'Articles

**Objectif :** définir les couleurs, les textes et les composants principaux pour créer une interface moderne, simple et responsive avec Tailwind CSS et Preline UI.

## Étape 1 — Choisir les couleurs et les textes

### 1. Palette de couleurs

| Élément | Classe Tailwind CSS | Utilisation |
|---|---|---|
| Couleur principale | `bg-indigo-600` | Boutons et liens importants |
| Couleur secondaire | `bg-blue-600` | Actions secondaires |
| Fond principal | `bg-gray-50` | Fond des pages |
| Fond des cartes | `bg-white` | Cartes des articles |
| Texte principal | `text-gray-900` | Titres et textes importants |
| Texte secondaire | `text-gray-500` | Descriptions |
| Texte sur bouton | `text-white` | Texte des boutons |

### 2. Typographie

| Élément | Classes Tailwind CSS |
|---|---|
| Grand titre | `text-3xl font-bold` |
| Sous-titre | `text-2xl font-semibold` |
| Titre de carte | `text-lg font-semibold` |
| Texte normal | `text-base` |
| Petit texte | `text-sm text-gray-500` |

## Étape 2 — Décrire les 4 composants

### 1. Header — En-tête

**Rôle :** afficher le nom du blog, le logo et les liens de navigation.

- **Ordinateur :** menu horizontal.
- **Mobile :** menu hamburger.

### 2. Hero — Section principale

**Rôle :** présenter le blog et encourager les visiteurs à découvrir les articles publiés.

- **Ordinateur :** texte et image côte à côte.
- **Mobile :** texte et image empilés verticalement.

### 3. Card — Carte d'article

**Rôle :** présenter un article avec son image, son titre, sa description et un bouton pour le consulter.

- **Ordinateur :** plusieurs articles affichés en grille.
- **Mobile :** une carte par ligne.

### 4. Footer — Pied de page

**Rôle :** afficher les informations du blog, les liens utiles et les droits d'auteur.

- **Ordinateur :** contenu organisé en plusieurs colonnes.
- **Mobile :** éléments empilés verticalement.

## Résumé — Responsive Design

| Composant | Ordinateur | Mobile |
|---|---|---|
| Header | Menu horizontal | Menu hamburger |
| Hero | `md:flex-row` | `flex-col` |
| Card | `md:grid-cols-3` | `grid-cols-1` |
| Footer | `md:grid-cols-3` | `grid-cols-1` |

**Règle importante : Mobile First.** On commence par concevoir l'interface pour mobile, puis on l'adapte aux écrans plus grands avec les préfixes responsive comme `md:`.