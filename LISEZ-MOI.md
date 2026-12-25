# CineClub

Une phrase qui décrit l'application et à qui elle s'adresse.

## Équipe
- Prénom NOM — abderahmane Hossni
- Prénom NOM — Abdellah houssini
- Prénom NOM — reda ennda
- Prénom NOM _ Yahya asaklil
- 
## Fonctionnalités
- Visiteur : ...
- Membre connecté : ...
- Administrateur : ...

## Installation (XAMPP)
1. Copier le dossier dans `htdocs/`.
2. Dans phpMyAdmin, créer la base `nom_de_la_base` (interclassement utf8mb4_unicode_ci),
   puis importer `sql/base.sql`.
3. Vérifier les paramètres de connexion dans `includes/config.php`.
4. Ouvrir http://localhost/nom-du-dossier/

## Comptes de test
| Rôle | Email | Mot de passe |
|---|---|---|
| Administrateur | admin@exemple.ma | ... |
| Membre | membre@exemple.ma | ... |

## Structure de la base de données
- `table1` : ... (relation avec `table2` : ...)
- ...

## Sécurité
Mesures mises en place : requêtes préparées, échappement des sorties, jetons CSRF,
mots de passe hachés, contrôle d'accès... (voir AUDIT.md)

## Usage de l'IA
- Outils utilisés : ...
- Pour quoi faire : ...
- Exemples d'erreurs repérées dans le code généré et corrigées : ...
- Ce que nous avons appris : ...
(détail dans JOURNAL-IA.md)

## Limites et améliorations possibles
- ...
