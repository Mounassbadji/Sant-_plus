# Guide du Projet - SANTÉ PLUS

Voici comment installer et tester votre application de gestion de clinique.

## 1. Installation

### Option A : Automatique (Recommandé)
1. Assurez-vous que WAMP ou XAMPP est lancé.
2. Copiez le dossier du projet dans `www` (WAMP) ou `htdocs` (XAMPP).
3. Ouvrez votre navigateur et allez sur : `http://localhost/Projet-Gestion-Clinique/install_db.php`.
4. Si tout va bien, cliquez sur le lien vers la page de connexion.

### Option B : Manuelle
1. Ouvrez **phpMyAdmin** (`http://localhost/phpmyadmin`).
2. Créez une nouvelle base de données nommée `sante_plus`.
3. Cliquez sur l'onglet **Importer** et choisissez le fichier `database.sql` fourni dans le projet.
4. Modifiez `config.php` si vous avez un mot de passe MySQL différent (par défaut vide).

## 2. Connexion

L'application a deux types d'utilisateurs. Voici les comptes de démo créés par l'installation :

*   **Secrétaire (Administrateur)**
    *   Utilisateur : `admin`
    *   Mot de passe : `admin123`
    *   *Accès à tout : Gestion patients, médecins, tous les RDV.*

*   **Médecins (Exemples)**
    *   Utilisateur : `dupont` / Mot de passe : `1234`
    *   Utilisateur : `martin` / Mot de passe : `1234`
    *   *Accès restreint : Voir uniquement son propre planning et changer le statut.*

    

## 3. Fonctionnalités à Tester

### En tant qu'Admin (`admin`) :
1.  **Gestion Patients** :
    *   Allez dans l'onglet "Patients".
    *   Ajoutez un patient (ex: "Thomas Anderson").
    *   Essayez de le rechercher dans la barre de recherche.
    *   Modifiez son numéro de téléphone.
2.  **Gestion Médecins** :
    *   Allez dans l'onglet "Médecins".
    *   Ajoutez un nouveau médecin (Note : cela crée aussi son compte utilisateur).
    *   Filtrez la liste par spécialité.
3.  **Gestion Rendez-vous** :
    *   Créez un RDV pour le patient "Thomas Anderson" avec le Dr "Dupont".
    *   **Test de conflit** : Essayez de créer un DEUXIÈME rendez-vous pour le Dr "Dupont" à la MÊME date et MÊME heure. Le système doit afficher une erreur.
    *   Modifiez un RDV pour le passer en "Annulé".
    *   Supprimez un RDV.

### En tant que Médecin (`dupont`) :
1.  Déconnectez-vous de l'admin.
2.  Connectez-vous avec `dupont` / `1234`.
3.  Vous devez voir "Mon Planning".
4.  Vous voyez le RDV créé par l'admin.
5.  Cliquez sur "Mettre à jour" et changez le statut à "Effectué".
6.  Vérifiez que la couleur change dans le tableau.

## 4. Structure du Code (Pour comprendre)

*   `config.php` : Se connecte à la base de données. Inclus partout.
*   `header.php` : Vérifie si on est connecté (`session`) et affiche le menu selon le rôle.
*   `index.php` : Page de login. Vérifie le mot de passe (`password_verify`).
*   `patients.php`, `medecins.php`, `rendezvous.php` : Pages qui affichent des listes (SELECT).
*   `..._ajout.php` : Pages avec formulaires pour Créer (INSERT).
*   `..._modifier.php` : Pages pour Modifier (UPDATE).
*   `install_db.php` : Petit script utilitaire pour créer la base de données rapidement.

Bon courage pour la suite de votre apprentissage !
