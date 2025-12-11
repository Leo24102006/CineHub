# Projet-Cinehub

# Membres : 
Lebas Enzo,
Havez Killian,
Monsterleet Léo,
Ait Manssour Nohmane

---

# Tags par jalon
| Jalon | Description | Lien |
|-------|-------------|------|
|   1    |     Base du projet , création du model de page , base de donnée, lister les films, gestion des cookies        |   [tag1](https://gitlab.univ-artois.fr/enzo_lebas/projet-cinehub/-/tags/version1)   |
|   2    |     Modification de la table films, Création des routes du CRUD, Gestion d’affichage des messages, Affichage de l’affiche du film |[tag2](https://gitlab.univ-artois.fr/enzo_lebas/projet-cinehub/-/tags/Version-final-jalon2) |
|   3    |     Configuration de Laravel Fortify, Mise à jour de la navbar, Modification de la méthode d’inscription, Les vues pour la réinitialisation et la modification du mot de passe, Envoi des emails, Personnalisation de l’initialisation du mot de passe, Envoi de l’email de réinitialisation du mot de passe, Gestion du profil utilisateur |[tag3](https://gitlab.univ-artois.fr/enzo_lebas/projet-cinehub/-/tags/version3.0) |

---

# Qui a fait quoi :
#Jalon 1 :

| Membre         | Tâches réalisées | Issues liées |
|----------------|------------------|--------------|
| Enzo           |  Gestion des composants et des layouts | 2.1.1.Créez les modèles de layout pour structurer les pages web avec Blade / 2.1.2.Identifiez les sections dans la page modèle qui seront communes (en-tête, navigation, pied de page) et les sections qui seront utilisées pour construire la réponse à une requête particulière /2.1.3.Chacun de ces éléments constitue un composant. Créez les composants Blade pour ces différentes parties à insérer dans le modèle / 2.1.4.Intégrez les composants dans le modèle /2.1.5.Créez la partie statique de votre application (page d’accueil, page de présentation, page contact) / 2.1.6.Créez les règles de routage pour ces pages.|
| Léo            |  Connexion à la base de données                |     3.1.1.Mettez en place une base de données sqlite pour stocker les films. 3.1.2.Créez une entité Film avec une migration, un modèle, une fabrique et un seeder. 3.1.3.Modifiez les fichiers créés pour définir les attributs de la classe Film. 3.1.4.Utilisez la fabrique pour générer des données factices. 3.1.5.Utilisez le seeder pour insérer des données factices dans la table films. 3.2 Verifiez que la table films a été créée dans la base de données factices ont été insérées.          |
| Killian        |  Création des vues et récupération des films                |  4.1.4.Créez un composant Blade pour afficher un film.  4.1.5.Créez une page qui liste les films en utilisant les composants Blade.  4.2.1.Modifiez la méthode index du contrôleur FilmController pour qu’elle puisse récupérer la liste des films filtrée en fonction d’un critère de recherche. 4.2.2.Modifiez la vue pour afficher un formulaire de recherche.  4.3.1.Modifiez la méthode index du contrôleur FilmController pour qu’elle puisse récupérer la liste des films filtrée en fonction d’un critère de recherche ou de la valeur d’un cookie.            |
| Nohmane        |Création du contrôleur et mise en place de l'affichage des films | 4.1.1Créez un contrôleur FilmController pour gérer les films. / 4.1.2Créez une règle de routage pour accéder à la liste des films. / 4.1.3 Créez une vue pour afficher la liste des films en utilisant les composants Blade. |


#Jalon 2 :

| Membre         | Tâches réalisées | Issues liées |
|----------------|------------------|--------------|
| Enzo           |  Gestion du controller, correction des bugs, Gestion des messages d'erreur et de succès | Mettre en place le contrôleur pour gérer les requêtes / Développer les vues pour afficher les détails d’un film et les formulaires de saisie ou la modification d’un film / Gestion des erreurs et validation des données / Afficher des messages de succès ou d’erreur après chaque opération / Faire le style de toutes les pages /|
| Léo            |                  |               |
| Killian        |   Carte du film , gestion des erreurs               | 1.4 Modifier la carte d’un film pour afficher l’affiche du film. / 1.6 Gestion des erreurs et validation des données.            |
| Nohmane        | |   |
---

#Jalon 3 :

| Membre         | Tâches réalisées | Issues liées |
|----------------|------------------|--------------|
| Enzo           |  Les vues pour la réinitialisation et la modification du mot de passe, Personnalisation de l’initialisation du mot de passe | Les vues pour la réinitialisation et la modification du mot de passe/Personnalisation de l’initialisation du mot de passe |
| Léo            |                  |               |
| Killian        |     Modification de la navbar pour login et guest / ajout champs nom et prenom / config des mails / création du profil            | 1.2.1 Modifiez le menu de navigation pour afficher les liens de connexion et d’inscription si l’utilisateur n’est pas connecté. / 1.2.2 Modifiez le menu de navigation pour afficher le lien de déconnexion si l’utilisateur est connecté / 1.3 (toutes les questions) ajout des champs nom et prenom/ 1.5 (toutes les questions) configuration pour les mails + test / 1.8 (toutes les questions) création de la page du profil             |
| Nohmane        | |   |
---

## Getting started

To make it easy for you to get started with GitLab, here's a list of recommended next steps.

Already a pro? Just edit this README.md and make it your own. Want to make it easy? [Use the template at the bottom](#editing-this-readme)!

## Add your files

- [ ] [Create](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#create-a-file) or [upload](https://docs.gitlab.com/ee/user/project/repository/web_editor.html#upload-a-file) files
- [ ] [Add files using the command line](https://docs.gitlab.com/topics/git/add_files/#add-files-to-a-git-repository) or push an existing Git repository with the following command:

```
cd existing_repo
git remote add origin https://gitlab.univ-artois.fr/enzo_lebas/projet-cinehub.git
git branch -M main
git push -uf origin main
```

## Integrate with your tools

- [ ] [Set up project integrations](https://gitlab.univ-artois.fr/enzo_lebas/projet-cinehub/-/settings/integrations)

## Collaborate with your team

- [ ] [Invite team members and collaborators](https://docs.gitlab.com/ee/user/project/members/)
- [ ] [Create a new merge request](https://docs.gitlab.com/ee/user/project/merge_requests/creating_merge_requests.html)
- [ ] [Automatically close issues from merge requests](https://docs.gitlab.com/ee/user/project/issues/managing_issues.html#closing-issues-automatically)
- [ ] [Enable merge request approvals](https://docs.gitlab.com/ee/user/project/merge_requests/approvals/)
- [ ] [Set auto-merge](https://docs.gitlab.com/user/project/merge_requests/auto_merge/)

## Test and Deploy

Use the built-in continuous integration in GitLab.

- [ ] [Get started with GitLab CI/CD](https://docs.gitlab.com/ee/ci/quick_start/)
- [ ] [Analyze your code for known vulnerabilities with Static Application Security Testing (SAST)](https://docs.gitlab.com/ee/user/application_security/sast/)
- [ ] [Deploy to Kubernetes, Amazon EC2, or Amazon ECS using Auto Deploy](https://docs.gitlab.com/ee/topics/autodevops/requirements.html)
- [ ] [Use pull-based deployments for improved Kubernetes management](https://docs.gitlab.com/ee/user/clusters/agent/)
- [ ] [Set up protected environments](https://docs.gitlab.com/ee/ci/environments/protected_environments.html)

***

# Editing this README

When you're ready to make this README your own, just edit this file and use the handy template below (or feel free to structure it however you want - this is just a starting point!). Thanks to [makeareadme.com](https://www.makeareadme.com/) for this template.

## Suggestions for a good README

Every project is different, so consider which of these sections apply to yours. The sections used in the template are suggestions for most open source projects. Also keep in mind that while a README can be too long and detailed, too long is better than too short. If you think your README is too long, consider utilizing another form of documentation rather than cutting out information.

## Name
Choose a self-explaining name for your project.

## Description
Let people know what your project can do specifically. Provide context and add a link to any reference visitors might be unfamiliar with. A list of Features or a Background subsection can also be added here. If there are alternatives to your project, this is a good place to list differentiating factors.

## Badges
On some READMEs, you may see small images that convey metadata, such as whether or not all the tests are passing for the project. You can use Shields to add some to your README. Many services also have instructions for adding a badge.

## Visuals
Depending on what you are making, it can be a good idea to include screenshots or even a video (you'll frequently see GIFs rather than actual videos). Tools like ttygif can help, but check out Asciinema for a more sophisticated method.

## Installation
Within a particular ecosystem, there may be a common way of installing things, such as using Yarn, NuGet, or Homebrew. However, consider the possibility that whoever is reading your README is a novice and would like more guidance. Listing specific steps helps remove ambiguity and gets people to using your project as quickly as possible. If it only runs in a specific context like a particular programming language version or operating system or has dependencies that have to be installed manually, also add a Requirements subsection.

## Usage
Use examples liberally, and show the expected output if you can. It's helpful to have inline the smallest example of usage that you can demonstrate, while providing links to more sophisticated examples if they are too long to reasonably include in the README.

## Support
Tell people where they can go to for help. It can be any combination of an issue tracker, a chat room, an email address, etc.

## Roadmap
If you have ideas for releases in the future, it is a good idea to list them in the README.

## Contributing
State if you are open to contributions and what your requirements are for accepting them.

For people who want to make changes to your project, it's helpful to have some documentation on how to get started. Perhaps there is a script that they should run or some environment variables that they need to set. Make these steps explicit. These instructions could also be useful to your future self.

You can also document commands to lint the code or run tests. These steps help to ensure high code quality and reduce the likelihood that the changes inadvertently break something. Having instructions for running tests is especially helpful if it requires external setup, such as starting a Selenium server for testing in a browser.

## Authors and acknowledgment
Show your appreciation to those who have contributed to the project.

## License
For open source projects, say how it is licensed.

## Project status
If you have run out of energy or time for your project, put a note at the top of the README saying that development has slowed down or stopped completely. Someone may choose to fork your project or volunteer to step in as a maintainer or owner, allowing your project to keep going. You can also make an explicit request for maintainers.
