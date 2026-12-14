# Plan Global & Répartition Complète — Projet Quizzeo

Ce document est la feuille de route officielle de notre équipe (3 personnes) pour développer **Quizzeo** en PHP 8 sur la semaine. Il détaille l'architecture globale du site, le parcours utilisateur, le contrat de données, les tâches précises de chacun et la checklist avant le rendu.

---

## 1. Vision globale du site & Parcours utilisateur

**Quizzeo** est une application web permettant à des élèves de passer des quiz de 5 questions, d'obtenir leur score corrigé, et à n'importe quel visiteur de créer un nouveau quiz et de le partager via un lien direct.

### Parcours 1 : Consulter et jouer à un quiz
1. **Accueil (`public/index.php`) :** L'utilisateur arrive sur le catalogue qui liste tous les quiz disponibles (les 2 quiz codés en dur + tous ceux enregistrés dans `data/quiz.json`). Chaque carte affiche le titre, la description et un bouton **« Commencer le quiz »**.
2. **Page du quiz (`public/quiz.php?id=...`) :** L'utilisateur clique sur un quiz. PHP lit l'identifiant dans l'URL (`$_GET['id']`), récupère les 5 questions et affiche un formulaire avec des boutons radio (3 choix par question). *Les bonnes réponses ne sont jamais présentes dans le HTML.*
3. **Correction (`public/quiz.php` en `POST`) :** L'utilisateur valide ses réponses. PHP vérifie les données côté serveur, calcule le score (`1 point` par bonne réponse, `0` si faux ou vide) et affiche le résultat sous la forme `4/5` avec le détail question par question (réponse donnée, bonne réponse, mention « Sans réponse » si vide). Deux liens permettent de **recommencer le quiz** ou de **revenir au catalogue**.

### Parcours 2 : Créer et partager un quiz
1. **Page de création (`public/creer.php`) :** Accessible depuis le menu de l'en-tête via le lien **« Créer un quiz »**. Affiche un formulaire complet avec le titre, la description et 5 blocs de questions (chacun avec un énoncé, 3 champs de réponse et un sélecteur pour indiquer la bonne réponse).
2. **Enregistrement (`public/creer.php` en `POST`) :** PHP vérifie qu'aucun champ n'est vide et que la bonne réponse correspond bien à l'un des 3 choix. Si tout est valide, PHP génère un identifiant unique (`uniqid()`), ajoute le quiz dans `data/quiz.json` sans écraser les précédents, et affiche un message de succès avec le **lien partageable** (`quiz.php?id=...`).
3. **Persistance :** Le quiz créé apparaît automatiquement sur l'accueil (`index.php`) et peut être joué par n'importe qui ouvrant son lien.

---

## 2. Arborescence complète du projet

Cette structure garantit la sécurité des données (le fichier JSON contenant les corrigés est hors du dossier accessible par le navigateur) et évite les conflits Git :

```text
quizzeo/
├── config.php                  # Constantes PROJECT_ROOT et BASE_URL (chemins absolus/relatifs)
├── data/                       # Hors du dossier public (non accessible via URL directe)
│   └── quiz.json               # Sauvegarde des quiz créés (initialisé avec [])
├── src/                        # Logique PHP pure (jamais appelée directement dans l'URL)
│   ├── donnees.php             # Tableau des 2 quiz de départ + fusion avec data/quiz.json
│   └── fonctions.php           # Fonctions : recherche par ID, calcul du score, sauvegarde JSON
├── public/                     # Racine web (dossier à ouvrir ou configurer sous XAMPP)
│   ├── index.php               # Page d'accueil : catalogue des quiz
│   ├── quiz.php                # Affichage d'un quiz (GET) + correction et score (POST)
│   ├── creer.php               # Formulaire de création d'un quiz (GET) + validation/JSON (POST)
│   ├── style.css               # Design global du site (typographie, couleurs, cartes, boutons)
│   └── fragments/
│       ├── en-tete.php         # Début du HTML (<head>, navigation avec Accueil & Créer un quiz)
│       └── pied.php            # Fin du HTML (<footer>, fermeture </body></html>)
├── PLAN_PROJET.md              # Ce fichier d'organisation
└── README.md                   # Documentation de lancement pour l'enseignant




Personne 1 : Architecture, Catalogue & Design (Front-end & Données)
Fichiers sous ta responsabilité : config.php, src/donnees.php, public/index.php, public/style.css, public/fragments/en-tete.php, public/fragments/pied.php

Étape 1 — Mise en place initiale :

Créer l'arborescence complète (public/, src/, data/) et initialiser data/quiz.json avec [].

Créer config.php avec PROJECT_ROOT (__DIR__) et BASE_URL pour que les liens fonctionnent partout.

Créer public/fragments/en-tete.php (incluant le lien CSS et le menu : Catalogue + Créer un quiz) et public/fragments/pied.php.

Étape 2 — Données de départ (src/donnees.php) :

Rédiger 2 quiz complets de 5 questions chacun (ex. : un quiz PHP et un quiz HTML/CSS) en respectant strictement le format du contrat de données.

Charger le contenu de data/quiz.json via file_get_contents() et json_decode(..., true), puis fusionner les quiz de départ et les quiz du JSON dans un seul tableau $tousLesQuiz.

Étape 3 — Page d'accueil (public/index.php) :

Inclure config.php, donnees.php et en-tete.php.

Boucler avec foreach sur $tousLesQuiz pour afficher chaque quiz (titre, description protégés par htmlspecialchars(), et lien quiz.php?id=...).

Étape 4 — Interface (public/style.css) :

Soigner la lisibilité : palette de couleurs cohérente, cartes propres pour les quiz, boutons bien visibles, mise en forme claire des formulaires et des résultats (vert pour bonne réponse, rouge pour erreur).







Personne 2 : Jeu du Quiz & Moteur de Correction (GET / POST)
Fichiers sous ta responsabilité : public/quiz.php, src/fonctions.php (fonctions de recherche et de score)

Étape 1 — Fonctions métier (src/fonctions.php) :

Écrire trouverQuizParId(array $quizListe, string $id): ?array qui parcourt le tableau et renvoie le quiz correspondant (ou null s'il n'existe pas).

Écrire calculerScore(array $questions, array $reponsesUtilisateur): array qui compare chaque réponse envoyée à $question['reponse'] et retourne le score total ainsi que le détail par question.

Étape 2 — Affichage du formulaire (public/quiz.php en GET) :

Récupérer l'ID via $_GET['id'] ?? '' et chercher le quiz avec trouverQuizParId().

Si l'ID est absent ou introuvable : renvoyer un code http_response_code(404), afficher un message clair (« Quiz introuvable ») et un lien vers index.php.

Si le quiz existe : générer le formulaire <form method="post"> avec une boucle foreach sur les 5 questions. Utiliser des <input type="radio" name="reponses[0]" value="0"> (groupés par index de question). Vérifier dans le code source navigateur qu'aucun indice de bonne réponse n'apparaît.

Étape 3 — Traitement et correction (public/quiz.php en POST) :

Vérifier que $_SERVER['REQUEST_METHOD'] === 'POST' et que le quiz existe toujours côté serveur.

Vérifier pour chaque question que la valeur reçue est bien un entier valide (0, 1 ou 2) ou absente (question non répondue).

Afficher le score final (X / 5), puis lister les 5 questions en précisant :

La réponse choisie par l'élève (ou « Aucune réponse donnée » si vide).

La bonne réponse attendue.

Ajouter deux boutons en bas : « Recommencer ce quiz » (quiz.php?id=...) et « Retour au catalogue » (index.php).




Personne 3 : Création de Quiz & Stockage JSON
Fichiers sous ta responsabilité : public/creer.php, data/quiz.json, src/fonctions.php (fonction d'enregistrement JSON)

Étape 1 — Formulaire de création (public/creer.php en GET) :

Afficher un formulaire <form method="post"> contenant :

Un champ texte pour le titre du quiz.

Un champ texte (ou <textarea>) pour la description.

Une boucle for ($i = 0; $i < 5; $i++) générant directement les 5 blocs de questions : énoncé, 3 champs pour les choix (0, 1, 2) et 3 boutons radio (ou un <select>) pour désigner la bonne réponse.

Pré-remplir les champs avec les valeurs déjà saisies en cas d'erreur de validation pour éviter à l'utilisateur de tout retaper.

Étape 2 — Validation stricte (public/creer.php en POST) :

Nettoyer toutes les chaînes avec trim().

Vérifier côté serveur que le titre et la description ne sont pas vides.

Pour chacune des 5 questions : vérifier que l'énoncé n'est pas vide, que les 3 choix sont remplis, et que la bonne réponse est bien définie (0, 1 ou 2).

Si une erreur est détectée : afficher un message précis indiquant quel champ ou quelle question corriger (ex. : « Erreur sur la question 3 : le choix 2 est vide »).

Étape 3 — Sauvegarde JSON (src/fonctions.php + creer.php) :

Générer un ID unique avec uniqid('quiz_').

Lire les quiz existants dans data/quiz.json avec json_decode(file_get_contents(...), true).

Ajouter le nouveau quiz au tableau et réécrire le fichier avec file_put_contents(..., json_encode($liste, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)).

Afficher un message de confirmation avec le lien direct vers le quiz créé (quiz.php?id=...) pour pouvoir le copier et le partager.