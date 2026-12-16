# Comprendre le User Flow

## 1. Objectif

Représenter le parcours principal suivi par un visiteur dans l'application **Blog Publication Article**, depuis l'ouverture du site jusqu'à la consultation d'un article.

## 2. Scénario principal

Le visiteur ouvre le site et arrive sur la page d'accueil. Il saisit un mot-clé dans la barre de recherche pour trouver un article. Si le champ est rempli et que l'article existe, le système affiche les résultats. Le visiteur sélectionne ensuite un article pour consulter son contenu détaillé.

## 3. Diagramme Mermaid

```mermaid
flowchart TD
    A[Ouvrir le site] --> B[Page d'accueil]
    B --> C[Saisir un mot-clé]
    C --> D[Lancer la recherche]
    D --> E{Champ vide ?}

    E -->|Oui| F[Demander une saisie]
    F --> C

    E -->|Non| G{Article trouvé ?}
    G -->|Oui| H[Afficher les résultats]
    H --> I[Choisir un article]
    I --> J[Consulter le détail de l'article]

    G -->|Non| K[Aucun article trouvé]
    K --> C
```

## 4. Cas particuliers

- **Recherche vide :** demander au visiteur de saisir un mot-clé.
- **Article trouvé :** afficher les résultats de recherche.
- **Aucun article trouvé :** afficher un message « Aucun article trouvé » et permettre une nouvelle recherche.

## 5. Conclusion

Le User Flow permet de visualiser les étapes et les décisions du visiteur dans l'application Blog Publication Article. Il facilite la préparation des maquettes des interfaces avant leur développement.