# Product Backlog Initial — Blog des Lauréats

**Projet :** Blog des Lauréats  
**Établissement :** SoliCode Tanger  
**Product Owner :** ESSARRAJ Fouad  
**Réalisé par :** Tasnime Sahli  
**Méthodologie :** Scrum

Le Blog des Lauréats est une plateforme web permettant de partager les expériences, les parcours professionnels et les réussites des anciens étudiants afin d’inspirer les étudiants actuels, de valoriser les lauréats et de centraliser leurs témoignages.

## 1. Règles

Chaque User Story utilise le format :

**En tant que** [utilisateur], **je veux** [besoin], **afin de** [valeur].

Les critères INVEST sont :

- **Independent :** indépendante des autres User Stories.
- **Negotiable :** négociable et modifiable.
- **Valuable :** apporte une valeur à l'utilisateur.
- **Estimable :** peut être estimée.
- **Small :** suffisamment petite pour être réalisée.
- **Testable :** peut être testée.

Les Story Points suivent la suite **1, 2, 3, 5, 8** et mesurent la complexité, l’effort et l’incertitude, sans représenter une durée.

| Priorité | Signification |
|---|---|
| Must Have | Indispensable au MVP. |
| Should Have | Important, mais non indispensable au MVP. |
| Could Have | Complémentaire et reportable. |
| Won't Have | Exclu du périmètre actuel. |

## 2. Epics

| ID | Epic | Description |
|---|---|---|
| EP-01 | Lecture & Recherche | Consulter, naviguer et rechercher les articles. |
| EP-02 | Auteurs & Profils | Gérer l'authentification et les profils. |
| EP-03 | Rédaction & Modération | Créer, modifier, valider et modérer les articles. |
| EP-04 | Administration & API | Administrer le site, les permissions et les données. |

## 3. Product Backlog

| ID | Epic | User Story | Valeur métier | Priorité | SP |
|---|---|---|---|---|---:|
| US-01 | EP-01 | En tant que lecteur, je veux lire un article complet afin de découvrir l'expérience d'un lauréat. | Découvrir les expériences | Must Have | 1 |
| US-02 | EP-01 | En tant que visiteur, je veux consulter les derniers articles afin de découvrir les nouvelles publications. | Découvrir les nouveautés | Must Have | 2 |
| US-03 | EP-01 | En tant que lecteur, je veux filtrer les articles par catégorie afin de trouver les sujets qui m'intéressent. | Faciliter la recherche | Must Have | 5 |
| US-07 | EP-01 | En tant que lecteur, je veux rechercher des articles sans recharger la page afin de naviguer rapidement. | Améliorer la navigation | Must Have | 3 |
| US-04 | EP-02 | En tant que lauréat, je veux me connecter et gérer mon profil afin de présenter mon parcours. | Valoriser les lauréats | Must Have | 5 |
| US-09 | EP-02 | En tant que visiteur, je veux consulter l'annuaire des lauréats afin de découvrir leurs parcours professionnels. | Découvrir les profils | Should Have | 3 |
| US-05 | EP-03 | En tant que lauréat, je veux rédiger et modifier un article avec des tags afin de partager mon expérience. | Partager les expériences | Must Have | 5 |
| US-06 | EP-03 | En tant que lauréat, je veux soumettre mon article et suivre son cycle de validation afin de connaître son état de publication. | Suivre les publications | Must Have | 8 |
| US-08 | EP-03 | En tant qu'administrateur, je veux modérer les articles et gérer les rôles et permissions afin de garantir la qualité et la sécurité du site. | Garantir la qualité et la sécurité | Must Have | 8 |
| US-10 | EP-04 | En tant que lecteur, je veux connaître le temps de lecture d'un article afin d'organiser mon temps. | Organiser la lecture | Could Have | 1 |
| US-11 | EP-04 | En tant que développeur, je veux accéder aux données via une API JSON sécurisée avec Sanctum afin de faciliter les intégrations. | Faciliter les intégrations | Should Have | 5 |
| US-12 | EP-04 | En tant que lecteur, je veux partager un article afin de faire découvrir les expériences des lauréats. | Diffuser les expériences | Could Have | 1 |

**Gestion des catégories :** En tant qu'administrateur, je veux ajouter, modifier et supprimer des catégories afin d'organiser les articles.

**Cycle de vie d'un article :** Brouillon → En attente → Publié → Archivé.

## 4. Ordonnancement

Le backlog est ordonné selon la valeur métier, les dépendances techniques et la capacité de réalisation.

1. Les **Must Have** constituent la priorité du MVP.
2. Les **Should Have** suivent les fonctionnalités essentielles.
3. Les **Could Have** sont réalisées selon la capacité disponible.
4. Les **Won't Have** sont exclues du périmètre actuel.

## 5. Répartition MoSCoW

| Priorité | Nombre |
|---|---:|
| Must Have | 8 |
| Should Have | 2 |
| Could Have | 2 |
| Won't Have | 0 |
| **Total** | **12** |

## 6. Validation

Le backlog doit être examiné avec le Product Owner, ESSARRAJ Fouad, pour vérifier les Epics, les critères INVEST, les estimations, les priorités MoSCoW et l'ordre des prochains Sprints.

**Statut :** Proposition initiale — En attente de validation.