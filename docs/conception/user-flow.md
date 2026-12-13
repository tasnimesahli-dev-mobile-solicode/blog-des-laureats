
# User Flow — Page d'accueil du Blog des Lauréats

## 1. Objectif

Ce document présente le parcours utilisateur sur la page
d'accueil du Blog des Lauréats.

Il décrit les interactions des trois profils :
- Youssef : apprenant qui souhaite lire des articles et découvrir les expériences des lauréats.
- Sara : lauréate qui souhaite partager son expérience.
- Visiteur : personne qui souhaite découvrir les articles du blog.

## 2. Acteurs et objectifs

| Acteur | Objectif |
|---|---|
| Youssef | Rechercher et lire des articles utiles pour son parcours professionnel. |
| Sara | Accéder à son espace lauréat pour publier ses expériences. |
| Visiteur | Découvrir les articles et les expériences partagées. |

## 3. Diagramme User Flow

```mermaid
flowchart TD
    A([Début : Arrivée sur le site]) --> B[Page d'accueil /]

    B --> C[Navbar]

    C --> D{Choix de l'utilisateur}

    D -->|Espace Lauréat| E[Page Login /login]
    E --> F[Connexion]
    F --> G([Accès à l'espace Lauréat])

    D -->|Découvrir les articles| H[Hero Section]
    H --> I[Afficher les articles]

    I --> J{Choisir une méthode de recherche}

    J -->|Filtrer par catégorie| K[Sélectionner une catégorie]
    J -->|Recherche| L[Saisir un mot-clé]
    J -->|Sans filtre| M[Afficher tous les articles]

    K --> N[Afficher les résultats]
    L --> N
    M --> N

    N --> O{Des articles sont disponibles ?}

    O -->|Non| P[Afficher un état vide]
    P --> Q[Modifier le filtre ou la recherche]
    Q --> I

    O -->|Oui| R[Afficher les cartes d'articles]

    R --> S{Choisir une action}

    S -->|Lecture rapide| T[Ouvrir une modale]
    S -->|Lire l'article| U[Ouvrir la fiche article]
    S -->|Voir le lauréat| V[Afficher la fiche lauréat]

    T --> W[Fermer la modale]
    W --> R

    U --> X[Lire le contenu de l'article]
    V --> Y[Consulter le profil du lauréat]

    X --> Z{Autre action ?}
    Y --> Z

    Z -->|Oui| I
    Z -->|Non| AA([Fin du parcours])
```

## 4. Description des étapes

### 4.1 Navbar (Barre de navigation)

La Navbar permet à l'utilisateur de naviguer dans le site.

Elle contient :
- Le logo du Blog des Lauréats.
- Le lien Accueil.
- Le lien Articles.
- Le bouton Espace Lauréat.

Le bouton Espace Lauréat redirige vers `/login`.

### 4.2 Hero Section

La Hero Section est la première section visible sur la page d'accueil.

Elle présente :
- Le titre du blog.
- Une courte description.
- Un bouton pour découvrir les articles.

Son objectif est de présenter le blog et d'encourager les visiteurs à explorer son contenu.

### 4.3 Filtres et recherche

L'utilisateur peut :
- Filtrer les articles par catégorie.
- Rechercher un article avec un mot-clé.
- Afficher tous les articles sans filtre.

Les résultats sont actualisés selon le choix de l'utilisateur.

### 4.4 Cartes d'articles

Chaque carte affiche :
- Le titre de l'article.
- Une image.
- Un résumé.
- La catégorie.
- Le nom du lauréat.
- La date de publication.

L'utilisateur peut choisir de lire l'article ou de consulter le profil de son auteur.

### 4.5 Lecture rapide et fiche lauréat

L'utilisateur dispose de plusieurs possibilités :

- **Modale de lecture rapide :** afficher un aperçu de l'article sans quitter la page d'accueil.
- **Fiche article :** ouvrir une page dédiée pour lire l'article complet.
- **Fiche lauréat :** consulter les informations et le parcours de l'auteur.

### 4.6 Pagination

La pagination permet de naviguer entre plusieurs pages d'articles.

Elle contient :
- Page précédente.
- Numéros des pages.
- Page suivante.

## 5. Cas particuliers et cas limites

### 5.1 État vide

Si aucun article ne correspond à la recherche ou à la catégorie sélectionnée :

- Afficher un message : « Aucun article trouvé ».
- Proposer de modifier la recherche.
- Permettre de réinitialiser les filtres.

### 5.2 Version mobile

Sur mobile :
- La Navbar devient un menu compact.
- Les cartes s'affichent en une seule colonne.
- Les filtres restent accessibles.
- Les boutons sont adaptés aux écrans tactiles.

### 5.3 Erreur de chargement

Si les articles ne peuvent pas être chargés :

- Afficher un message d'erreur.
- Proposer un bouton pour réessayer.
- Éviter de laisser une page blanche.

### 5.4 Aucun résultat après pagination

Si l'utilisateur accède à une page qui ne contient aucun article, afficher un message adapté et proposer de revenir à une page disponible.

## 6. Conclusion

Ce User Flow permet de visualiser les différents parcours des utilisateurs sur la page d'accueil du Blog des Lauréats.

Il facilite la compréhension de la navigation et prépare la réalisation de la maquette de l'interface utilisateur.
