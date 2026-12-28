# Modélisation — Phase Conception : Diagramme de Classes Statique (Itération 1)

- **Itération du diagramme :** Itération 1 (Sprint 1).
- **Itération précédente :** Aucune. C'est la première version du diagramme.
- **Périmètre :** Ce diagramme montre les données du Blog. Il ne montre pas les actions entre les composants. Ces actions sont présentées dans le diagramme de séquence.

## 1. Diagramme de Classes Statique (Itération 1)

```mermaid
classDiagram
    class Article {
        +int id
        +string title
        +string slug
        +text excerpt
        +longText content
        +string author_name
        +int reading_time
        +boolean is_published
        +datetime published_at
    }
```

## 2. Règles Structurelles (Itération 1)

- Chaque `Article` possède un identifiant unique `id`.
- Chaque article possède un `slug` unique. Il sert à créer son URL.
- `is_published` indique si l'article est publié ou non.
- `published_at` indique la date et l'heure de publication.
- `reading_time` indique le temps de lecture en minutes. Sa valeur doit être au minimum 1.

## 3. Évolution du diagramme

Dans cette première version, nous avons une seule classe : `Article`.

Dans une prochaine version (Itération 2), nous pouvons ajouter une nouvelle classe, par exemple `Category`, pour organiser les articles par catégories.

Chaque nouvelle version permet d'améliorer le diagramme selon les besoins du projet.