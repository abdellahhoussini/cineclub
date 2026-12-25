# Ciné-Club du Campus — partie administrateur (séances 6 à 8)

Un administrateur connecté peut **ajouter, modifier et supprimer des films**.
Les films, les séances et les comptes sont maintenant dans MySQL ; les réservations
restent dans `data/reservations.json`.

## Installation (LAMPP)

1. Copiez ce dossier dans `/opt/lampp/htdocs/` (par exemple `/opt/lampp/htdocs/cineclub-admin`).
2. Démarrez Apache et MySQL : `sudo /opt/lampp/lampp start`.
3. Ouvrez `http://localhost/phpmyadmin`, onglet **Importer**, choisissez `sql/cineclub.sql`.
   Cela crée la base `cineclub_php` (films, séances, comptes). Réimporter remet la base à zéro.
4. Ouvrez `http://localhost/cineclub-admin/`.

Les réglages de connexion sont dans `includes/config.php` (`DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`).

## Comptes de test

| Email | Mot de passe | Rôle |
|---|---|---|
| admin@cineclub.ma | Admin2026! | administrateur |
| membre@cineclub.ma | Membre2026! | membre (reçoit l'erreur 403 sur les pages de gestion) |

Changez ces mots de passe sur tout serveur accessible depuis Internet.

## Nouvelles pages

| Page | Rôle |
|---|---|
| `connexion.php`, `deconnexion.php` | Connexion (`password_verify`) et déconnexion (POST + jeton CSRF) |
| `admin-films.php` | Liste paginée des films (6 par page) : Modifier / Supprimer |
| `film-ajouter.php` | Ajout d'un film |
| `film-modifier.php?id=…` | Modification (formulaire prérempli) |
| `film-supprimer.php?id=…` | Confirmation (GET) puis suppression (POST) |

## Nouveaux fichiers dans `includes/`

`db.php` (connexion PDO), `session.php` (session, messages flash, droits, CSRF),
`requetes.php` (toutes les requêtes SQL), `validation.php` (lecture et validation du formulaire),
`formulaire-film.php` (formulaire partagé ajout / modification), `pagination.php`.

`donnees.php` a été supprimé : ses films et séances sont dans `sql/cineclub.sql`.

## Ce qui vient de chaque séance

- **Séance 6** : PDO, requêtes préparées partout (recherche du programme comprise), fonctions d'accès aux données.
- **Séance 7** : CRUD complet, un seul formulaire pour l'ajout et la modification, validation côté serveur,
  suppression en POST avec confirmation, messages de retour, pagination (`LIMIT` / `OFFSET`).
- **Séance 8** : sessions, `password_hash` / `password_verify`, rôle `admin`, `exigerAdministrateur()` sur chaque page
  de gestion, jeton CSRF sur tous les formulaires POST, `session_regenerate_id`, messages d'erreur sans détail technique.

## À savoir

- Supprimer un film supprime aussi ses séances (`ON DELETE CASCADE`) et leurs réservations dans le fichier JSON.
- L'affiche se choisit dans la liste des images du dossier `images/` (liste blanche). Pour une nouvelle affiche,
  copiez d'abord l'image dans `images/`.
- Un film ajouté n'a pas encore de séance : il apparaît au programme avec « Aucune séance programmée ».
- Les noms d'affiches ont été remis avec leur casse exacte (`SpiderMan Brand New Day.jpg`, etc.) : Linux distingue
  majuscules et minuscules.

  me
  
