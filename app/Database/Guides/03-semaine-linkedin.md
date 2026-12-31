titre: Planifiez votre semaine LinkedIn
resume: Préparez vos posts de la semaine avec Claude, puis programmez-les avec Google Sheets et Zapier, sans coder.
parcours: linkedin
langue: fr
statut: brouillon
---
## Générez votre tableau de bord
Claude rédige et organise vos prochains posts dans un tableau de bord interactif.
1. Ouvrez [Claude](https://claude.ai) et créez un compte si nécessaire.
2. Importez votre profil LinkedIn en PDF.
3. Copiez-collez le prompt ci-dessous.

```
You are my personal LinkedIn Content Strategist and Ghostwriter.
I will attach my LinkedIn profile as a PDF.
First, analyze my profile to understand:
- My profession
- My expertise
- My experience
- My industry
- My target audience
- My personal brand
- The topics I should become known for on LinkedIn
Then create a LinkedIn content plan for the NEXT WEEK (2–3 posts).

## Output format
Build everything as a beautiful, modern, interactive HTML dashboard (not Markdown and not PDF).
The dashboard should look like a professional content planner with:
- Clean modern design
- Responsive layout
- Soft professional colors
- Cards for each post
- Clickable tabs or buttons for each publishing day
- Expand/collapse sections to reveal the full post
- Progress indicators
- Copy-to-clipboard buttons for each post
- Small icons where appropriate
- A polished UI that feels like a lightweight web app

## Weekly Planner
For each planned post include:
- Publishing day
- Recommended publishing time
- Topic
- Objective
- Format
- Why this topic fits my profile

[À COMPLÉTER PAR YESMINE : le PDF saute ici une partie du prompt]
- Opinion posts
- Industry insights
- Practical tips
- Personal branding
- Lessons learned
- Case studies
Only recommend a carousel if the topic genuinely benefits from being broken into multiple slides.

## Content
Write the complete LinkedIn post for every item.
Requirements:
- Sound completely human.
- Never sound AI-generated.
- Avoid clichés and repetitive LinkedIn formulas.
- Don't invent experiences or achievements.
- Keep posts engaging and easy to read.
- End naturally without forcing a question or CTA.
- Suggest 3–5 relevant hashtags.
If you recommend a carousel, don't design it. Simply provide:
- Title
- Slide-by-slide outline
- Suggested visuals for each slide
- Caption
- Hashtags

## Scheduling
At the top of the dashboard, add an input to save a Google Apps Script Web App URL in localStorage.
At the bottom, include a button labeled "Schedule Next Week's Posts".
When clicked:
- Show a confirmation modal listing all planned posts.
- On confirmation, send the posts as JSON to the saved Web App URL using:
fetch(webAppUrl, {
  method: "POST",
  mode: "no-cors",
  headers: { "Content-Type": "application/json" },
  body: JSON.stringify(posts)
[À COMPLÉTER PAR YESMINE : la fin du prompt manque dans le PDF]
```
> Claude affiche l’interface dans une fenêtre dédiée. Téléchargez le fichier, puis double-cliquez dessus pour l’ouvrir dans votre navigateur.

## Créez votre tableau Google Sheets
Ce tableau, hébergé sur votre propre Google Drive, stocke vos posts.
1. Ouvrez le [modèle Google Sheets](https://docs.google.com/spreadsheets/d/1tyLlUDl-pvULnF8KHwakx02SuHixK9ySWE9YcKQN1KE/copy).
2. Cliquez sur « Créer une copie ».
3. Renommez le tableau « Linkedin Schedule », en supprimant « Copie de ».

## Activez la passerelle Apps Script
Elle permet à votre tableau de bord d’envoyer vos posts dans Google Sheets.
1. Dans votre copie, cliquez sur **Extensions > Apps Script**.
2. À gauche, cliquez sur l’horloge « Déclencheurs », puis en bas à droite sur « Ajouter un déclencheur ».
3. Choisissez la fonction **libererPostsProgrammes**, le déploiement **Head**, la source **Déclencheur horaire**, le type **Intervalle en minutes** et l’intervalle **Toutes les minutes**. Enregistrez.
4. Cliquez sur **Déployer > Nouveau déploiement**, puis sur l’engrenage et « Application Web ».
5. Réglez « Exécuter en tant que » sur **Moi** et « Qui a accès » sur **Tout le monde**, puis cliquez sur « Déployer ».
6. Copiez l’URL de l’application web : elle se termine par /exec.

> Google affiche une alerte, car l’application n’est pas validée. Vous venez de créer ce script : cliquez sur « Paramètres avancés », puis « Accéder à votre projet » et « Continuer ».
> Ne partagez pas l’URL /exec : toute personne qui la possède peut envoyer des posts dans votre tableau.

## Connectez votre tableau de bord
1. Ouvrez le fichier HTML dans votre navigateur.
2. Collez l’URL /exec dans le champ en haut de la page, puis cliquez sur « Enregistrer ».
3. Cliquez sur « Planifier la semaine » : vos posts apparaissent dans Google Sheets.
4. Pour tester, remplacez dans « Sheet1 » la date et l’heure du premier post par celles du moment. Après quelques minutes, la ligne passe dans la feuille « File d’attente ».

## Automatisez la publication avec Zapier
1. Créez un compte sur [Zapier](https://zapier.com). Vérifiez ce que comprend l’offre gratuite au moment de votre inscription.
2. Dans « App connections », cliquez sur « Create connection », cherchez LinkedIn et connectez votre profil. L’action utile est « Create Share Update ».
3. Ouvrez le [modèle Zapier](https://zapier.com/templates/details/automatisez-votre-semaine-sur-linkedin-avec-google-sheets-52da7d?secret=MTp0ZW1wbGF0ZTpfRTBFaXRZaW5waUJsbGlXcTdtcXdCYlNya0JEelpBUTl1VFczNzMtaGw0OmxiNXo5ZA), puis cliquez sur « Try it » et « Next ».
4. Connectez votre compte Google Sheets et validez la connexion LinkedIn, puis cliquez sur « Publish Zap ».
5. Cliquez sur le stylo de l’étape Google Sheets. Dans « Configure », choisissez le tableau « Linkedin Schedule » et la feuille « File d’attente ».
6. Cliquez sur « Continue », « Test trigger », puis « Continue with selected record ».
7. Lancez « Test step », puis cliquez sur « Publish ».

Vos posts partent ensuite au jour et à l’heure programmés.
