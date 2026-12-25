# Cas d'utilisation : Visiteur (Itération 1)

```mermaid
usecase-beta
    actor Visiteur("Visiteur / Apprenant")

    systemBoundary "Cas d'utilisation : Visiteur (Itération 1)"
        UC1_1("UC1.1 : Consulter la liste des articles publiés")
        UC1_2("UC1.2 : Lire un article publié complet")
    end

    Visiteur -- UC1_1
    Visiteur -- UC1_2
    UC1_2 ..> : extend UC1_1
```