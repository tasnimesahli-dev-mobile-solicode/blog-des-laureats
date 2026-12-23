---
marp: true
title: Blog des Lauréats — Sprint 1
description: Création de la page d'accueil sous Laravel
lang: fr-FR
paginate: true
size: 16:9
theme: default
style: |
  section {
    font-family: Arial, sans-serif;
    font-size: 24px;
    padding: 45px 60px;
    background: #ffffff;
    color: #202020;
  }
  h1 {
    color: #183D32;
    font-size: 36px;
    border-bottom: 3px solid #83B547;
    padding-bottom: 10px;
  }
  h2 {
    color: #183D32;
    font-size: 28px;
  }
  strong {
    color: #183D32;
  }
  code {
    font-size: 19px;
    background: #edf3e8;
    color: #183D32;
  }
  li {
    margin-bottom: 10px;
  }
  section.cover {
    background: #183D32;
    color: white;
    text-align: center;
    justify-content: center;
  }
  section.cover h1 {
    color: white;
    border-bottom: 3px solid #C7F36B;
    font-size: 48px;
  }
  section.cover h2 {
    color: white;
  }
  section.cover strong {
    color: #C7F36B;
  }
---

<!-- _class: cover -->
<!-- _paginate: false -->

# Blog des Lauréats

## Sprint 1 — Création de la page d'accueil sous Laravel

**Présenté par :** Tasnime Sahli

**Formateur :** ESSARRAJ Fouad

Centre SoliCode Tanger — OFPPT

Promotion 2026

---

# Plan de la présentation

1. Informations générales
2. Objectif du Sprint
3. Critères d'acceptation
4. Travail à réaliser — Issues GitHub
5. Productions attendues
6. Definition of Done
7. Vérification du travail

---

# 1. Informations générales

| Élément | Information |
|---|---|
| Projet | Blog des Lauréats |
| Sprint | Sprint 1 |
| Titre | Création de la page d'accueil sous Laravel |
| Niveau d'encadrement | Découvrir (Imiter) |
| Durée prévue | 10 jours ouvrés |
| Début | 22/12/2026 |
| Fin | 01/01/2027 |
| User Story | US-01 — Lire un article |
| Estimation | 2 Story Points — Epic 1 |

---

# 2. Objectif du Sprint

**Sprint Goal :**

Permettre au lecteur de voir les articles publiés sur la page d'accueil et de lire le contenu complet d'un article.

### Parcours du lecteur

1. Le lecteur ouvre la page d'accueil.
2. Il voit les articles publiés.
3. Il clique sur un article.
4. Il lit le contenu complet.

---

# User Story — US-01

**Lire un article**

> En tant que lecteur, je veux lire un article publié dans son intégralité afin de découvrir les conseils et expériences d'un lauréat.

### Informations

- **Epic :** Epic 1
- **Estimation :** 2 Story Points
- **Acteur :** Lecteur

---

# Périmètre fonctionnel

Le Sprint 1 permet de :

- Afficher une liste simple des articles publiés.
- Ouvrir un article depuis la page d'accueil.
- Afficher les informations et le contenu de l'article.
- Afficher une erreur 404 si l'article est inaccessible.

**Note :** La liste simple sert à accéder à US-01. Les fonctionnalités complètes de US-02 restent à planifier séparément.

---

# 3. Critères d'acceptation

US-01 est terminée si :

1. Le lecteur accède à l'accueil sans connexion.
2. L'accueil affiche uniquement les articles publiés.
3. Chaque article ouvre sa page de consultation.
4. La page affiche le titre, l'auteur, la date et le contenu complet.
5. Un brouillon ou un article inexistant retourne une erreur 404.
6. Les routes nommées fonctionnent.
7. Les tests automatisés passent.

---

# Architecture MVC + Service

### Parcours d'une demande

**Lecteur → Route → Controller → Service → Model → MySQL**

Le Controller reçoit les données et les envoie à la vue Blade.

### Rôle de chaque partie

- **Model :** gérer les données des articles.
- **View (Blade) :** afficher les pages.
- **Controller :** recevoir les demandes et retourner une réponse.
- **Service :** regrouper les requêtes sur les articles.

---

# 4. Travail à réaliser

### Issues GitHub du Sprint 1

| Issue | Travail |
|---|---|
| #1 | Planification du Sprint |
| #2 | Architecture MVC + Service |
| #3 | Modélisation UML |
| #4 | Base de données MySQL |
| #5 | Service ArticleService |
| #6 | Contrôleurs, routes et vues |
| #7 | Tests PHPUnit |
| #8 | Validation et bilan du Sprint |

---

# Issue #1 — Organisation du Sprint 1

- **Travail :** Diviser US-01 en tâches techniques, préparer le document du Sprint 1 et créer les Issues sur GitHub.
- **Livrable :** `sprints/sprint-1.md` et les Issues GitHub de US-01.
- **Commit :**

`docs(scrum): planifier sprint 1 et publier les issues US-01 (Closes #1)`

---

# Issue #2 — Architecture MVC + Service

- **Travail :** Étudier le rôle de chaque partie de MVC et de la couche Service. Expliquer dans ADR-01 pourquoi cette architecture est choisie pour consulter les articles.
- **Livrable :** `docs/architecture/adr-01-consultation-article.md`.
- **Commit :**

`docs(architecture): documenter architecture MVC + Service et ADR-01 (Closes #2)`

---

# Issue #3 — Analyse et conception UML

- **Travail :** Créer le diagramme de contexte, les cas d'utilisation du visiteur et du Sprint 1, puis le diagramme de classes autour de `Article`.
- **Livrables :**
  - `docs/analyse/uml-contexte-iteration-1.md`
  - `docs/analyse/uml-cas-visiteur-iteration-1.md`
  - `docs/analyse/uml-cas-sprint-1-iteration-1.md`
  - `docs/conception/uml-classes-iteration-1.md`
- **Commit :** `docs(uml): modeliser contexte, cas utilisation et classes (Closes #3)`

---

# Issue #4 — Préparation de la base MySQL

- **Travail :** Créer la table `articles` avec une migration, le modèle `Article`, la Factory et le Seeder. Ajouter des articles publiés et des brouillons pour les tests.
- **Livrables :** Migration, `Article`, `ArticleFactory` et `ArticleSeeder`.
- **Commit :**

`feat(db): creer migration, modele Article, factory et seeder (Closes #4)`

---

# Issue #5 — Gestion des articles

**Compétence :** T.321.131

- **Travail :** Créer un service pour récupérer la liste des articles publiés et consulter un seul article publié. Mettre les requêtes Eloquent dans ce service.
- **Livrable :** Classe `ArticleService`.
- **Commit :**

`feat(service): creer ArticleService pour lister et consulter les articles (Closes #5)`

---

# Issue #6 — Affichage des articles

- **Travail :** Créer les contrôleurs, les routes nommées, le layout Blade et les pages d'accueil, de détail et d'erreur 404. Ajouter le favicon et la pagination si elle est prévue dans le Sprint.
- **Livrables :**
  - `HomeController` et `ArticleController`
  - Routes nommées et `favicon.svg`
  - `app.blade.php` et `home.blade.php`
  - `articles/show.blade.php`
  - `errors/404.blade.php`
- **Commit :** `feat(web): ajouter controleurs, vues Blade, 404 et pagination (Closes #6)`

---

# Issue #7 — Tests avec PHPUnit


- **Travail :** Préparer la base de test avec `RefreshDatabase`. Vérifier la liste des articles publiés, la consultation d'un article et l'erreur 404 pour un brouillon ou un article inexistant.
- **Livrables :**
  - `ArticleServiceTest`
  - `ArticleConsultationTest`
- **Commit :**

`test(phpunit): ajouter tests unitaires et feature pour US-01 (Closes #7)`

---

# Issue #8 — Validation du Sprint 1

- **Travail :** Contrôler la DoD, présenter l'application pendant la Sprint Review 1, réaliser un test utilisateur, préparer le Sprint 2 et faire la rétrospective.
- **Livrables :**
  - `docs/qualite/rapport-dod-sprint-1.md`
  - `sprints/pv-review-1.md`
  - `docs/design-thinking/test-utilisateur-sprint-1.md`
  - `scrum/backlog-refinement-s2.md`
  - `sprints/retrospective-1.md`
- **Commit :** `docs(scrum): verifier DoD, review 1, refinement S2 et retrospective (Closes #8)`

---

# 5. Productions attendues

### Documentation

- Document de planification du Sprint 1.
- Issues GitHub de US-01.
- Diagrammes UML et fiche ADR-01.
- Rapport de vérification de la DoD.
- Compte-rendu de Review et test utilisateur.
- Backlog Refinement S2 et rétrospective.

---

# Productions attendues — Application

### Base de données

- Migration `articles`, modèle `Article`.
- `ArticleFactory` et `ArticleSeeder`.

### Développement

- `ArticleService`, contrôleurs et routes.
- Page d'accueil et page de consultation.
- Layout Blade et page 404.

### Tests

- `ArticleServiceTest` et `ArticleConsultationTest`.

---

# 6. Definition of Done — DoD

Le Sprint est terminé si :

- [ ] Les Issues sont réalisées ou leur état est documenté.
- [ ] Le code respecte MVC + Service.
- [ ] La migration fonctionne sur MySQL.
- [ ] Le modèle, la Factory et le Seeder fonctionnent.
- [ ] L'accueil affiche les articles publiés.
- [ ] La page de détail affiche le contenu complet.

---

# Definition of Done — Suite

- [ ] Les brouillons et les articles inexistants retournent 404.
- [ ] Les tests PHPUnit passent.
- [ ] Le parcours est testé sans bug bloquant.
- [ ] Le code et la documentation sont sur GitHub.
- [ ] La Sprint Review et la rétrospective sont réalisées.
- [ ] Les améliorations et les tâches restantes sont dans le backlog.

---

# 7. Vérification du travail

| Scénario | Résultat attendu |
|---|---|
| Ouvrir l'accueil | Voir les articles publiés |
| Cliquer sur un article | Ouvrir sa page de détail |
| Lire un article | Voir le titre, l'auteur, la date et le contenu |
| Ouvrir un brouillon | Erreur 404 |
| Ouvrir un article inexistant | Erreur 404 |
| Exécuter PHPUnit | Les deux classes de test passent |

---

# Sprint Review 1

### Démonstration prévue

1. Ouvrir la page d'accueil.
2. Présenter la liste des articles.
3. Cliquer sur un article publié.
4. Lire son contenu complet.
5. Vérifier l'erreur 404.
6. Présenter les résultats des tests.

Le Product Owner valide le travail ou demande des corrections.

---

# Conclusion

Le Sprint 1 vise à livrer une première fonctionnalité :

**Lire un article publié depuis la page d'accueil.**

- Scrum pour organiser le travail.
- UML pour préparer la conception.
- Laravel et MySQL pour développer l'application.
- PHPUnit pour vérifier le fonctionnement.

---

<!-- _class: cover -->

# Merci pour votre attention

## Questions ?