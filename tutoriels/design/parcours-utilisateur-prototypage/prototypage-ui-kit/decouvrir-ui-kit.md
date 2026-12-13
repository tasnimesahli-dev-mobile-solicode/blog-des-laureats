# UI Kit — Blog de Publication des Articles

## 1. Présentation

Cet UI Kit définit les règles visuelles du projet Blog de Publication des Articles.

Il permet de garder un design cohérent, moderne et facile à utiliser sur toutes les pages du site.

Le design utilise :
- Tailwind CSS pour le style.
- Preline UI pour les composants réutilisables.
- Un design responsive pour mobile, tablette et ordinateur.

---

## 2. Palette de couleurs

Le blog utilise une palette basée sur le bleu, le blanc et le gris pour avoir une interface moderne et lisible.

| Utilisation | Couleur | Classe Tailwind CSS |
|---|---|---|
| Couleur principale | Bleu | `bg-blue-600` |
| Couleur principale au survol | Bleu foncé | `hover:bg-blue-700` |
| Couleur secondaire | Gris foncé | `bg-slate-800` |
| Fond principal | Gris très clair | `bg-slate-50` |
| Fond des cartes | Blanc | `bg-white` |
| Texte principal | Gris foncé | `text-slate-900` |
| Texte secondaire | Gris | `text-slate-500` |
| Bordures | Gris clair | `border-slate-200` |
| Texte des boutons | Blanc | `text-white` |

### Utilisation des couleurs

- Bleu : boutons principaux et liens importants.
- Blanc : cartes et zones de contenu.
- Gris clair : arrière-plan des pages.
- Gris foncé : titres et textes importants.

---

## 3. Typographie

La typographie définit la taille et l'épaisseur des textes.

| Élément | Classes Tailwind CSS |
|---|---|
| Titre principal | `text-3xl md:text-4xl font-bold` |
| Titre de section | `text-2xl font-bold` |
| Titre d'article | `text-lg font-semibold` |
| Texte normal | `text-base text-slate-700` |
| Description | `text-sm text-slate-500` |
| Petit texte | `text-xs text-slate-500` |

---

## 4. Bordures, ombres et espacements

| Élément | Classe Tailwind CSS | Utilisation |
|---|---|---|
| Coins arrondis | `rounded-lg` | Cartes et boutons |
| Coins très arrondis | `rounded-xl` | Grandes sections |
| Ombre légère | `shadow-sm` | Cartes |
| Ombre au survol | `hover:shadow-md` | Interaction avec les cartes |
| Espacement intérieur | `p-4` | Contenu des cartes |
| Espacement extérieur | `m-4` | Marge autour des éléments |
| Transition | `transition duration-300` | Animation au survol |

---

## 5. Les 4 composants principaux

### 5.1 Header / Navbar

**Rôle :**

Afficher le logo du blog et les liens de navigation pour permettre à l'utilisateur de se déplacer facilement entre les pages.

**Contenu :**
- Logo du blog.
- Accueil.
- Articles.
- Catégories.
- Connexion.

**Classes Tailwind CSS :**

`flex items-center justify-between bg-white px-6 py-4 shadow-sm`

**Responsive :**
- Mobile : logo et menu hamburger.
- Tablette : menu simplifié.
- Ordinateur : logo et liens affichés horizontalement.

### 5.2 Hero Section

**Rôle :**

Présenter le blog et attirer l'attention des visiteurs avec un titre, une description et un bouton.

**Contenu :**
- Titre : « Découvrez nos articles ».
- Description : « Explorez des articles sur différentes catégories. »
- Bouton : « Découvrir les articles ».

**Classes Tailwind CSS :**

`bg-blue-600 text-white px-6 py-16 text-center rounded-xl`

**Responsive :**
- Mobile : titre, description et bouton affichés verticalement.
- Ordinateur : contenu centré avec possibilité d'ajouter une image à côté.

### 5.3 Card / Carte d'article

**Rôle :**

Présenter chaque article de manière organisée pour permettre à l'utilisateur de consulter son contenu.

**Contenu :**
- Image de l'article.
- Titre.
- Catégorie.
- Description courte.
- Bouton « Lire la suite ».

**Classes Tailwind CSS :**

`bg-white rounded-xl shadow-sm border border-slate-200 p-4 hover:shadow-md transition duration-300`

**Responsive :**
- Mobile : une carte par ligne.
- Tablette : deux cartes par ligne.
- Ordinateur : trois cartes par ligne.

### 5.4 Footer

**Rôle :**

Afficher les informations complémentaires du blog à la fin de la page.

**Contenu :**
- Nom du blog.
- Description.
- Liens utiles.
- Informations de contact.
- Droits d'auteur.

**Classes Tailwind CSS :**

`bg-slate-800 text-white px-6 py-8`

**Responsive :**
- Mobile : informations organisées verticalement.
- Ordinateur : informations organisées en plusieurs colonnes.

---

## 6. Responsive Design

Le site doit s'adapter à toutes les tailles d'écran.

| Écran | Organisation |
|---|---|
| Mobile | Une colonne et menu adapté |
| Tablette | Deux colonnes pour les articles |
| Ordinateur | Trois colonnes pour les articles |

### Classes Responsive utilisées

- `flex-col` : organiser les éléments verticalement.
- `md:flex-row` : organiser les éléments horizontalement sur les écrans moyens.
- `grid-cols-1` : afficher une colonne.
- `sm:grid-cols-2` : afficher deux colonnes.
- `lg:grid-cols-3` : afficher trois colonnes.

---

## 7. Règles de cohérence

Pour garder le même design sur toutes les pages :

- Utiliser le bleu comme couleur principale.
- Garder les mêmes tailles de titres.
- Utiliser les mêmes styles de boutons.
- Utiliser les mêmes bordures et ombres pour les cartes.
- Respecter les règles Responsive.
- Réutiliser les mêmes composants sur les différentes pages.

---

## 8. Conclusion

Cet UI Kit constitue la base visuelle du Blog de Publication des Articles.

Il facilite la création des interfaces, améliore l'expérience utilisateur et garantit une identité visuelle cohérente sur toutes les pages du projet.