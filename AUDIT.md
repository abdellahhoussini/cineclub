# Audit de sécurité — Ciné-Club du Campus

Audit réalisé par relecture du code de chaque fichier (`includes/` et pages), avec la check-list de la séance 8,
puis par des tests manuels. La colonne « Comment le vérifier » permet de refaire chaque test soi-même.

## 1. Mesures en place

| # | Risque | Mesure | Où dans le code | Comment le vérifier |
|---|---|---|---|---|
| 1 | **Injection SQL** | Requêtes préparées partout (`prepare` + `execute`, marqueurs `?` et `:nom`). `LIMIT` / `OFFSET` liés avec `bindValue(..., PDO::PARAM_INT)`. | `includes/requetes.php` (toutes les fonctions) | Taper `' OR 1=1 --` dans la recherche du programme : 0 film, aucune erreur. Même saisie dans l'email de connexion : connexion refusée. |
| 2 | **XSS** (code injecté dans la page) | `echapperHtml()` sur toute donnée affichée, y compris celles qui viennent de la base et les messages flash. | `includes/fonctions.php`, utilisée dans toutes les pages | Ajouter un film dont le titre est `<script>alert(1)</script>` : il s'affiche comme texte, rien ne s'exécute. |
| 3 | **CSRF** | Jeton aléatoire par session (`random_bytes`), champ caché dans chaque formulaire POST, `verifierCsrf()` appelée en premier dans chaque traitement POST (comparaison avec `hash_equals`). | `includes/session.php` ; connexion, inscription, mot de passe, réservation, contact, déconnexion, ajout / modification / suppression de film | Avec les outils de développement, supprimer le champ caché `csrf` d'un formulaire puis l'envoyer : erreur 403. |
| 4 | **Vol de la base : mots de passe** | `password_hash` (bcrypt, sel aléatoire) à l'inscription et au changement de mot de passe ; `password_verify` à la connexion. Jamais de mot de passe en clair. | `requetes.php` (`ajouterUtilisateur`, `modifierMotDePasse`, `ancienMotDePasseCorrect`), `connexion.php` | Dans phpMyAdmin, la colonne `mot_de_passe` commence par `$2y$`. Deux comptes avec le même mot de passe ont des empreintes différentes. |
| 5 | **Contrôle d'accès** | `exigerConnexion()` (réservation, changement de mot de passe) et `exigerAdministrateur()` (gestion des films) appelées **dans chaque page** concernée, suivies de `exit`. Le lien du menu n'est qu'un confort. | `includes/session.php` ; `reservation.php`, `mot-de-passe.php`, `admin-films.php`, `film-ajouter.php`, `film-modifier.php`, `film-supprimer.php` | Visiteur sur `admin-films.php` : redirection vers la connexion. Membre connecté : erreur 403. |
| 6 | **Élévation de privilèges** | Le rôle n'est jamais lu dans un formulaire : `ajouterUtilisateur()` écrit `'membre'` dans la requête. Le rôle est lu dans la base, puis gardé en session. | `includes/requetes.php`, `includes/session.php` | Ajouter un champ `role=admin` au formulaire d'inscription avec les outils de développement : le compte créé reste `membre`. |
| 7 | **Vol / fixation de session** | Cookie `httponly`, `samesite=Lax`, `secure` en HTTPS, `use_strict_mode`. `session_regenerate_id(true)` à la connexion, à la déconnexion et au changement de mot de passe. | `includes/session.php`, `mot-de-passe.php` | La valeur de `PHPSESSID` change après la connexion. `document.cookie` dans la console n'affiche pas `PHPSESSID`. |
| 8 | **Actions déclenchées par un lien** | Suppression d'un film et déconnexion uniquement en **POST** avec jeton ; la page de suppression demande une confirmation. | `film-supprimer.php`, `deconnexion.php` | `deconnexion.php` ouvert dans la barre d'adresse : erreur 405. `film-supprimer.php?id=1` en GET : affiche seulement la confirmation. |
| 9 | **Données falsifiées** | Validation côté serveur : longueurs (`mb_strlen`), `FILTER_VALIDATE_INT` pour les identifiants, pages et durées ; places limitées à 1–60 sans doublon ; vérification que la séance appartient au film. | `includes/validation.php`, `reservation.php`, pages avec `?id=` ou `?page=` | `film-modifier.php?id=abc` : 404. Envoyer `places[]=999` : valeur ignorée. |
| 10 | **Chemins ou valeurs inventés** | Liste blanche des affiches : seules les images du dossier `images/` sont acceptées. | `listerAffichesDisponibles()`, `validerFilm()` | Envoyer l'affiche `images/../includes/config.php` : refusée. |
| 11 | **Double réservation** | Clé `UNIQUE (id_seance, numero_place)` + transaction : on insère directement et la base arbitre. Si une place est prise, tout est annulé (`rollBack`). | `sql/cineclub.sql`, `enregistrerReservation()` | Réserver les places 7 et 1 alors que la 1 est prise : message d'erreur et la place 7 n'est pas enregistrée. |
| 12 | **Réservation au nom d'un autre** | Le nom du client vient de la session, pas d'un champ de formulaire. | `reservation.php` | Il n'existe aucun champ « nom » à falsifier. |
| 13 | **Énumération des comptes** | Un seul message à la connexion : « Email ou mot de passe incorrect ». | `connexion.php` | Essayer un email inconnu, puis un mauvais mot de passe : même message. |
| 14 | **Fuite d'informations** | Détail des erreurs envoyé au journal (`error_log`), message neutre à l'écran, code HTTP 500. | `includes/db.php`, `enregistrerReservation()` | Arrêter MySQL puis recharger le site : message générique, sans nom de base ni d'utilisateur. |
| 15 | **Intégrité des données** | Clés étrangères avec `ON DELETE CASCADE` (film → séances → réservations), `UNIQUE` sur l'email, transaction. | `sql/cineclub.sql` | Supprimer un film : ses séances et ses réservations disparaissent. |

## 2. Limites connues (non corrigées)

| Limite | Risque | Piste de correction |
|---|---|---|
| Pas de limite de tentatives de connexion | Mots de passe essayés en boucle | Compter les échecs en session (ou en base) et bloquer le formulaire 5 minutes après 5 échecs |
| HTTPS non activé en local | Le cookie ne passe en `secure` que sous HTTPS | Obligatoire en production |
| Mots de passe des comptes de test publics (`Admin2026!`) | Accès administrateur à quiconque lit le dépôt | Les changer avant toute mise en ligne (page « Mot de passe ») |
| L'inscription indique qu'un email est déjà utilisé | Permet de savoir qu'une adresse est inscrite | Compromis courant ; l'éviter demanderait une confirmation par email |
| Inscription simultanée avec le même email | La contrainte `UNIQUE` lèverait une exception non interceptée | Intercepter l'erreur comme dans `enregistrerReservation()` |
| `contact.php` lit `trim($_POST["nom"] ?? "")` | Une valeur envoyée sous forme de tableau (`nom[]=x`) provoque une erreur | Utiliser `lireChampPost("nom")`, qui gère ce cas |
| Réimporter `sql/cineclub.sql` échoue | Problème de robustesse (pas de faille) : `DROP TABLE seances` est refusé tant que `reservations` existe | Ajouter `DROP TABLE IF EXISTS reservations;` avant les autres `DROP` |

## 3. Conclusion

Les principales failles du programme (injection SQL, XSS, CSRF, mots de passe, accès non autorisé, vol de session)
sont traitées et vérifiables par un test simple. Les limites restantes concernent surtout la mise en production
(HTTPS, comptes de test, limitation des tentatives).
