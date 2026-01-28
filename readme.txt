***************************
Fonctionnement fichiers PHP
***************************

Accueil.php Accueil1.php:


Ajout.php:
Page permettant aux utilisateurs d'ajouter une nouvelle ruche à leur compte. Elle utilise un formulaire HTML pour envoyer la demande et un script PHP pour traiter l'ajout de la ruche dans la base de données.

appel_donnees.php:
Script PHP utilisé pour récupérer et stocker les données des capteurs spécifiés dans une liste. Il inclut un autre fichier recuperer_donnees.php qui contient les fonctions de récupération de données.

recuperer_donnees.php:
Script PHP essentiel pour récupérer les données de température et d'humidité d'un capteur spécifique et stocker ces données dans la base de données. Il utilise cURL pour obtenir les données du capteur via l'API Domoticz pour les insérer dans données la base de données.

Connexion.php:
Cette page permet aux utilisateurs de se connecter à leur compte. Elle utilise un formulaire de connexion pour saisir l'email et le mot de passe, et un script PHP pour vérifier les informations et pour démarrer la session utilisateur.

Contact.php:
Page qui permet aux utilisateurs d'envoyer un message de contact via un formulaire. Les données saisies sont ensuite enregistrées dans la base de données (Contact).

Deconnexion.php:
Script PHP qui permet la déconnection  de l'utilisateur en supprimant toutes les données de session et en redirigeant l'utilisateur vers la page d'accueil.

Inscription.php:
Cette page permet de s'inscrire en entrant des données et une cléf d'activation unique qui sera supprimer dans la base de données (Compte) une fois utilisées. Les données entréer par l'utilisateur seront inscrite dans la base de données (Utilisateur) et l'utilisateur poura se connecter avec.

MesRuches.php:


Notification.php:


Parametre.php:
L'utilisateur entrera des données (float) qui seront replacer dans la base de données (Materiel) afin d'activer ou de désactiver les équipements (visible dans la pgae Mes Ruches) pour gerer la température et l'humidité de ses ruches.

Resultat.php Resultat1.php:

