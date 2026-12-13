
# User Flow — Blog de Publication des Articles

## Objectif
Permettre à un visiteur de rechercher un article et de consulter ses détails.

## Diagramme Mermaid

```mermaid
flowchart TD
    A[Visiteur]
    B[Page d'accueil]
    C[Consulter la liste des articles]
    D[Rechercher un article]
    E{Article trouvé ?}
    F[Afficher les résultats]
    G[Afficher un message aucun résultat]
    H[Choisir un article]
    I[Consulter les détails de l'article]
    J[Fin]

    A --> B
    B --> C
    C --> D
    D --> E
    E -->|Oui| F
    E -->|Non| G
    F --> H
    H --> I
    I --> J
```

## Description
Le visiteur accède à la page d'accueil, consulte les articles
et effectue une recherche.

- Si l'article existe, le système affiche les résultats.
- Si aucun article n'existe, le système affiche un message.
- Le visiteur peut choisir un article et consulter ses détails.
