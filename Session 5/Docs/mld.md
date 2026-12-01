# MLD – Portfolio

## 1. Table PROFIL

- **id_profil** (PK)
- nom
- titre
- description
- email
- github

## 2. Table COMPETENCE

- **id_competence** (PK)
- nom
- image
- description
- id_profil (FK)

## 3. Table PROJET

- **id_projet** (PK)
- titre
- description
- image
- lien
- date_creation
- id_profil (FK)

## 4. Table PROJET_COMPETENCE

- **id_projet** (PK, FK)
- **id_competence** (PK, FK)

## 5. Relations entre les tables

- Un profil possède plusieurs compétences (1,N).
- Un profil réalise plusieurs projets (1,N).
- Un projet peut utiliser plusieurs compétences (1,N).
- Une compétence peut être utilisée dans plusieurs projets (1,N).

## 6. Organisation des données

Les données du Portfolio sont centralisées dans un fichier externe `portfolio.json`.

Ce fichier contient trois parties :

- `profil` : les informations personnelles.
- `competences` : la liste des compétences.
- `projets` : la liste des projets.

## 7. Objectif

Organiser les données du Portfolio pour faciliter leur gestion, leur réutilisation et leur affichage avec PHP.