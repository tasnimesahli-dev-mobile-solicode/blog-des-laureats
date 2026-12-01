---
marp: true
theme: default
paginate: true
size: 16:9
title: Planifier et piloter un Sprint
---
![Logo OFPPT](../product%20backlog/images/ofppt-logo.png) ![Logo SoliCode](../product%20backlog/images/solicode-logo.png)

# Planifier et piloter un Sprint

**Projet Technique : Blog  des Articles**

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

---
## 1. Sprint Planning

Le Sprint Planning est une réunion au début du Sprint.

L'équipe décide :

- L'objectif du Sprint.
- Les User Stories à réaliser.
- Les tâches à faire.

---

## 2. Sprint Goal

Le Sprint Goal est l'objectif principal du Sprint.

Il donne une direction à l'équipe.

### Exemple

> Permettre à l'administrateur d'ajouter et de consulter les articles du blog.

---

## 3. Sprint Backlog

Le Sprint Backlog contient les User Stories choisies pour le Sprint.

| User Story | Story Points |
|---|---:|
| Ajouter un article | 5 |
| Consulter les articles | 3 |
| **Total** | **8 SP** |

---

## 4. Découpage en micro-tâches

Une User Story est divisée en petites tâches techniques.

Chaque tâche dure entre **1 et 3 heures**.

| Micro-tâche | Durée |
|---|---:|
| Créer le formulaire article | 2h |
| Valider les données | 1h |
| Développer le traitement PHP | 3h |
| Enregistrer l'article en base de données | 2h |

---

## 5. Kanban

Kanban est un tableau visuel.

Il permet de voir l'avancement des tâches.

| À faire | En cours | À tester | Terminé |
|---|---|---|---|
| Validation | Traitement PHP | Formulaire article | Liste articles |
| Enregistrement DB | | | |

---

## 6. WIP — Travail en cours

WIP signifie **Work In Progress**.

La limite WIP fixe le nombre maximum de tâches en cours.

### Exemple

**WIP Limit = 2**

L'équipe travaille sur 2 tâches maximum en même temps.

Elle termine une tâche avant de commencer une autre.

---

## 7. Daily Scrum

Le Daily Scrum est une réunion de **15 minutes maximum**.

Chaque membre répond à 3 questions :

- Qu'ai-je fait hier ?
- Que vais-je faire aujourd'hui ?
- Est-ce que j'ai un blocage ?

---

## 8. Exemple de blocage

**Blocage :** L'article ne s'enregistre pas dans la base de données.

**Action :** L'équipe vérifie le DAO et la connexion MySQL.

---

# Conclusion

Sprint Goal → Sprint Backlog → Micro-tâches → Kanban → Daily Scrum

Une bonne organisation permet de suivre le travail, de terminer les tâches et de résoudre les problèmes rapidement.