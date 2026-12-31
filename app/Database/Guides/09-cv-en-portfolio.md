titre: Transformez votre CV en portfolio personnel
resume: Demandez à Claude un site portfolio animé à partir de votre CV, sans écrire une ligne de code.
parcours: cv
langue: fr
---
Votre CV dit aux recruteurs ce que vous avez fait. Un portfolio leur montre **qui vous êtes, ce que vous savez faire et sur quels projets vous avez travaillé**.

## Ce que votre portfolio peut contenir
- **Introduction** : nom, titre professionnel, disponibilité
- **Compétences** : indicateurs animés et technologies
- **Expérience** : postes, entreprises et dates sur une frise
- **Projets** : descriptions et technologies utilisées
- **Formation et langues**
- **Contact**

Cette méthode est utile aux étudiants, jeunes diplômés, freelances, développeurs, designers, consultants, et à toute personne qui veut renforcer sa présence en ligne.

## Créez votre site
1. Préparez votre **CV au format PDF**, le plus complet et précis possible.
2. Ouvrez [Claude](https://claude.ai), démarrez une conversation et importez votre CV.
3. Copiez-collez le prompt ci-dessous.
4. Ouvrez le fichier HTML obtenu dans votre navigateur.

```
Je télécharge mon CV.
Lis-le entièrement et crée pour moi un site portfolio personnel en une seule page, entièrement animé, sous la forme d’un seul fichier HTML autonome, en utilisant toutes les informations présentes dans mon CV.

## Design et thème
Crée une esthétique claire, moderne et élégante.
N’utilise PAS de design sombre ou austère.
L’arrière-plan doit être lumineux, aéré et professionnel, avec des dégradés subtils.
Tu es libre de choisir une palette de couleurs moderne et harmonieuse.
Ne te limite PAS à des couleurs prédéfinies.
Utilise un mélange équilibré de 2 à 3 couleurs principales et de 1 à 2 couleurs d’accent.
Privilégie des tons doux, pastel ou légèrement vibrants selon l’harmonie générale du design.
Assure une bonne lisibilité et une bonne accessibilité.
Ajoute une animation de particules en direct avec des points flottants et de fines lignes de connexion utilisant des couleurs complémentaires de la palette choisie.
Utilise les polices Google Fonts suivantes :
- Syne pour les titres
- DM Sans pour le texte courant
Crée un curseur personnalisé animé composé d’un petit point lumineux et d’un anneau plus grand qui le suit.
La lueur doit correspondre aux couleurs du thème choisi.
Ajoute une texture de bruit subtile pour apporter de la profondeur.
Elle doit rester très légère et élégante.
Crée une barre de défilement personnalisée et minimaliste assortie au thème choisi.

## Écran de chargement
Crée un écran de chargement en plein écran affichant mes initiales.
Ajoute une barre de progression animée avec un dégradé adapté à la palette de couleurs choisie.
L’écran de chargement doit disparaître progressivement après environ 2 secondes.

## Navigation
Crée une barre de navigation fixe utilisant un effet glassmorphism avec un effet de verre dépoli clair.
Utilise un flou léger et une ombre subtile pour conserver une apparence propre et moderne.
Anime la barre de navigation afin qu’elle glisse vers le bas lors du chargement de la page.
Affiche mon nom comme logo à gauche.
Place les liens de navigation à droite.
Ajoute une animation fluide de soulignement au survol des liens de navigation.
Active un défilement fluide entre les différentes sections.

## Section d’introduction
Crée une section d’introduction en deux colonnes.
### Colonne gauche
Ajoute un indicateur de disponibilité sous la forme d’un badge moderne et discret.
Affiche mon nom dans un format large et élégant avec une animation de dégradé lumineux basée sur la palette de couleurs choisie.
Affiche mon titre professionnel sous mon nom.
Ajoute deux boutons d’appel à l’action avec un style moderne, doux et légèrement arrondi.
### Colonne droite
Crée une carte flottante en 3D contenant mes initiales, mon rôle professionnel et 3 statistiques clés extraites de mon CV.
Ajoute une animation de rotation lente et continue.
L’animation doit rester élégante et subtile, sans être distrayante.
Ajoute une sphère lumineuse douce derrière la carte en utilisant les couleurs d’accent du thème.
Ajoute un anneau en pointillés subtil autour de l’avatar, assorti à la palette sélectionnée.

## Section Compétences
Crée des barres de compétences animées qui se remplissent lorsque la section entre dans la zone visible de l’écran.
Utilise IntersectionObserver afin que l’animation commence uniquement lorsque les compétences deviennent visibles.
Extrais toutes les compétences pertinentes et leurs niveaux de maîtrise à partir de mon CV.
Après le remplissage de chaque barre de compétence, ajoute un effet de balayage lumineux subtil utilisant la couleur d’accent du thème.
Crée un nuage de technologies contenant les technologies mentionnées dans mon CV.
Fais légèrement remonter les technologies lorsque l’utilisateur les survole.

## Section Expérience
Crée une timeline verticale avec une bordure élégante utilisant un dégradé basé sur le thème sélectionné.
Crée une carte pour chaque expérience professionnelle.
Chaque carte doit apparaître progressivement lorsque l’utilisateur fait défiler la page.
Ajoute un léger effet de soulèvement et une lueur douce basée sur le thème au survol.
Extrais toutes les expériences professionnelles pertinentes de mon CV, notamment :
- Intitulé du poste
- Entreprise
- Dates
- Lieu
- Description

Ajoute des badges ou des tags mettant en évidence les éléments importants, en utilisant des couleurs douces provenant du thème sélectionné.

## Section Projets
Crée une grille de projets responsive.
Utilise 3 colonnes sur ordinateur, 2 colonnes sur tablette et 1 colonne sur mobile.
Chaque carte de projet doit inclure :
- Nom du projet
- Description
- Technologies utilisées
- Une petite icône ou un élément visuel
Extrais tous les projets pertinents de mon CV.
Ajoute des effets élégants au survol.
Lorsque l’utilisateur survole une carte de projet, soulève-la doucement et crée un balayage subtil en dégradé le long de sa bordure supérieure en utilisant les couleurs du thème sélectionné.

## Formation et langues
Crée des cartes minimalistes et épurées pour mon parcours académique.
Affiche clairement :
- Diplôme
- Établissement
- Moyenne ou score lorsqu’il est disponible
Affiche mon niveau dans les différentes langues sous forme de badges animés avec un style doux basé sur le thème sélectionné.

## Section Contact
Crée une section de contact en deux colonnes.
### Colonne gauche
Crée des cartes contenant mes coordonnées :
- Email
- Téléphone
- Lieu
- Disponibilité
Ajoute un effet fluide de déplacement vers la droite lorsque l’utilisateur survole les cartes de contact.
### Colonne droite
Crée un avatar animé affichant mes initiales.
Ajoute 3 anneaux concentriques qui s’agrandissent progressivement avec une lueur douce basée sur les couleurs du thème sélectionné.

## Animations requises
Inclue toutes les animations suivantes :
- Disparition progressive de l’écran de chargement au chargement de la page
- Curseur lumineux personnalisé avec anneau suiveur
- Arrière-plan de particules connecté en direct utilisant les couleurs du thème sélectionné
- Animation de dégradé lumineux sur le nom dans la section d’introduction
- Carte flottante en 3D avec rotation lente et continue
- Animations d’apparition au défilement : apparition vers le haut, glissement vers la gauche, glissement vers la droite
Les barres de compétences doivent s’animer uniquement lorsqu’elles entrent dans la zone visible de l’écran.
Ajoute un marquee défilant en continu pour les entreprises ou clients s’ils sont présents dans mon CV.
Ajoute le balayage en dégradé au survol des cartes de projets le long de leur bordure supérieure.
Ajoute les anneaux concentriques animés dans la section Contact.

## Exigences techniques
Utilise uniquement HTML, CSS et JavaScript natifs.
N’utilise aucun framework.
N’utilise aucune bibliothèque JavaScript externe.
Toutes les animations doivent utiliser des keyframes CSS et du JavaScript natif.
Le site doit être entièrement responsive.
Sur les appareils mobiles, les mises en page comportant plusieurs colonnes doivent automatiquement passer sur une seule colonne.
Tout doit être contenu dans un seul fichier .html autonome.
Le fichier final doit pouvoir être ouvert directement dans n’importe quel navigateur moderne.

## Exactitude du contenu
Utilise les informations de mon CV comme source de référence.
N’invente aucune expérience professionnelle, aucun projet, aucune qualification, aucune entreprise, aucune compétence, aucune réalisation, aucune statistique ni aucune coordonnée.
Si une information n’est pas disponible dans mon CV, ne l’invente pas.
Adapte la mise en page à la quantité d’informations disponible.
Ne crée pas de sections vides simplement pour remplir l’espace.
Le résultat final doit donner l’impression d’un portfolio personnel premium conçu spécifiquement autour de mon profil professionnel, et non d’un modèle générique.
Retourne le fichier HTML complet et autonome.
```

## Personnalisez le résultat
La première version est un point de départ. Poursuivez la conversation et demandez des modifications précises : couleurs, animations, typographie, ordre des sections, affichage mobile.

## Vérifiez avant de partager
> Votre CV reste la source de vérité. Si une information n’y figure pas, mieux vaut ne pas l’afficher que de laisser l’IA l’inventer.

- Contrôlez votre nom, votre titre, les dates, les entreprises, les projets et les statistiques.
- Vérifiez vos coordonnées.
- Testez chaque lien et chaque bouton, sur ordinateur et sur mobile.
- Assurez-vous que les animations ne gênent pas la lecture.
- Ouvrez le fichier dans un autre navigateur.

[Préparer d’abord mon CV](/cv-ats)
