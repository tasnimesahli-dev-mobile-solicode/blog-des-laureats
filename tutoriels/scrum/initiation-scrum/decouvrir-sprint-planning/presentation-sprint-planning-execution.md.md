---
marp: true
theme: default
paginate: true
size: 16:9
title: Planifier et piloter un Sprint
---

<!-- _class: lead -->

![Logo OFPPT](../decouvrir-product-backlog/images/ofppt-logo.png) ![Logo SoliCode](../decouvrir-product-backlog/images/solicode-logo.png)

# Planifier et piloter un Sprint

**Projet Technique : Blog des Articles**

**Présenté par : Tasnime Sahli**  
**Encadré par : ES-Sarraj Fouad**

---

## Plan

1. Sprint Planning
2. Sprint Goal
3. Sprint Backlog
4. Découpage en micro-tâches
5. Kanban
6. Limite WIP
7. Daily Scrum
8. Gestion d'un blocage
9. Travail à faire

---

## 1. Sprint Planning

Le Sprint Planning est une réunion organisée au début du Sprint.

L'équipe décide :

- L'objectif du Sprint.
- Les User Stories à réaliser.
- Les tâches à effectuer.

---

## 2. Sprint Goal

Le Sprint Goal est l'objectif principal du Sprint.

Il donne une direction à l'équipe et définit le résultat attendu.

### Exemple

> Permettre à l'administrateur d'ajouter et de consulter les articles du blog.

---

## 3. Sprint Backlog

Le Sprint Backlog contient les User Stories sélectionnées pour le Sprint et le travail nécessaire pour les réaliser.

| User Story | Story Points |
|---|---:|
| Ajouter un article | 5 |
| Consulter les articles | 3 |
| **Total** | **8 SP** |

---

## 4. Découpage en micro-tâches

Une User Story est divisée en petites tâches techniques.

Chaque tâche peut durer entre **1 et 3 heures**.

| Micro-tâche | Durée |
|---|---:|
| Créer le formulaire article | 2h |
| Valider les données | 1h |
| Développer le traitement PHP | 3h |
| Enregistrer l'article en base de données | 2h |

---

## 5. Kanban

Kanban est un tableau visuel qui permet de suivre l'avancement des tâches.

| À faire | En cours | À tester | Terminé |
|---|---|---|---|
| Validation | Traitement PHP | Formulaire | Liste articles |
| Enregistrement DB | | | |

---

## 6. WIP — Travail en cours

WIP signifie **Work In Progress**.

La limite WIP fixe le nombre maximum de tâches en cours en même temps.

### Exemple

**WIP Limit = 2**

L'équipe travaille sur 2 tâches maximum en même temps.

Elle termine une tâche avant d'en commencer une nouvelle.

---

## 7. Daily Scrum

Le Daily Scrum est une réunion quotidienne de **15 minutes maximum**.

Chaque membre répond à 3 questions :

- Qu'ai-je fait hier ?
- Que vais-je faire aujourd'hui ?
- Est-ce que j'ai un blocage ?

---

## 8. Exemple de blocage

**Blocage :** L'article ne s'enregistre pas dans la base de données.

**Action :** Vérifier le DAO, la connexion MySQL et le traitement PHP pour trouver l'erreur.

---

## 9. Travail à faire

### Fiche de synthèse — Blog des Articles

**1. Rôle des éléments Scrum**

- Sprint Planning : organiser le travail au début du Sprint.
- Sprint Goal : définir l'objectif principal du Sprint.
- Sprint Backlog : lister les User Stories et les tâches sélectionnées.
- Kanban : visualiser et suivre l'avancement du travail.

---

## 10. Proposition d'un Sprint Goal

### Projet Technique : Blog des Articles

**Sprint Goal :**

Permettre à l'administrateur d'ajouter, de modifier et de consulter les articles du Blog des Articles.

Cet objectif permet de commencer le développement de la gestion des articles.

---

## 11. Découpage en 3 tâches

Pour atteindre le Sprint Goal, je propose trois tâches :

| Tâche | Description |
|---|---|
| 1. Créer le formulaire | Saisir le titre et le contenu de l'article. |
| 2. Traiter les données | Vérifier et valider les données avec PHP. |
| 3. Enregistrer l'article | Enregistrer les données dans MySQL et afficher les articles. |

---

## 12. Suivi des tâches avec Kanban

Voici un exemple de suivi des tâches de mon projet :

| À faire | En cours | Terminé |
|---|---|---|
| Enregistrer l'article | Créer le formulaire | — |
| Tester l'affichage | Traiter les données | — |

---

<!-- _class: lead -->

# Conclusion

Sprint Planning → Sprint Goal → Sprint Backlog → Micro-tâches → Kanban → Daily Scrum

Une bonne planification permet de définir un objectif clair, d'organiser les tâches et de suivre leur avancement jusqu'à la réalisation du Sprint.