# CLAUDE.md

Instructions pour Claude Code sur ce dépôt.

## Le projet

Site CV et portfolio personnel de Clément Demetz, en ligne sur **clement-demetz.com**. Il s'adresse surtout aux recruteurs, en France et à l'étranger.

Il a été créé pour un module d'anglais de l'IUT d'Annecy. L'évaluation est passée : **les consignes du cours ne s'appliquent plus**, le contenu, le design et la technique sont libres.

## Mise en ligne

- Hébergement : Hostinger. **Chaque push sur `main` met le site en ligne automatiquement** : vérifier avant de pousser, et ne pousser que si je le demande.
- Le cache est réglé dans `.htaccess` : CSS et JS gardés 10 minutes, images 7 jours. Pour remplacer une image, donner un nouveau nom au fichier.

## Langues

- **Contenu du site : en anglais** (textes, titres, boutons, attributs `alt`, `<title>`, métadonnées). Soigner l'orthographe et la grammaire.
- **Ponctuation anglaise : pas d'espace avant `? ; : !`.**
- **Messages de commit et commentaires dans le code : en anglais**, par cohérence avec le reste du projet.
- **Échanges avec moi : en français.**

## Stack technique

- Aujourd'hui : HTML5, CSS3 et JavaScript vanilla, sans framework ni build.
- Ce n'est plus une obligation : un framework (Laravel par exemple), un CMS ou un outil de build peuvent être proposés s'ils apportent un vrai gain. Me demander avant d'en ajouter un.
- Tant que le site reste statique : il doit fonctionner en ouvrant simplement `index.html`, donc chemins **relatifs** uniquement (jamais de `/` au début).
- Pas de dépendance externe sans me demander. La police Inter est hébergée avec le site.

## Structure

```
index.html          Page d'accueil (Home)
about.html          Présentation (About)
experience.html     Parcours et expériences / CV (Experience)
work.html           Projets / réalisations (Work)
interests.html      Centres d'intérêt (Interests)
contact.html        Contact
assets/
  css/variables.css   Variables CSS (couleurs, typographie, espacements) — source unique des valeurs de design
  css/base.css        Reset, typographie, styles globaux, mise en page
  css/components.css  Composants réutilisables (header, nav, boutons, cartes, footer…)
  js/main.js          Tout le JavaScript du site
  fonts/              Police Inter
  img/                Images (about, interest, projects)
  pdf/cv/             CV (PDF)
  pdf/projects/       Documents des projets (PDF)
```

Ordre de chargement des CSS dans chaque page : `variables.css`, puis `base.css`, puis `components.css`.

## Conventions

### HTML
- HTML sémantique : `header`, `nav`, `main`, `section`, `article`, `footer`, une seule `<h1>` par page, hiérarchie de titres respectée.
- `<html lang="en">`, `<meta charset="UTF-8">`, `<meta name="viewport">`, un `<title>` et une `<meta name="description">` propres à chaque page.
- Le header et le footer sont identiques sur les 6 pages : toute modification doit être reportée partout. Le lien de la page courante porte `aria-current="page"`.
- Indentation de 2 espaces.

### CSS
- Aucune couleur, taille de police ou espacement « en dur » : utiliser les variables de `variables.css`.
- Approche desktop-first : styles écrits d'abord pour grand écran, puis adaptés aux écrans plus petits avec des media queries `max-width`.
- Noms de classes clairs en anglais et en kebab-case (ex. `project-card`, `site-header`).
- Pas de `!important` sauf cas justifié.

### JavaScript
- Pas d'erreur dans la console.

### Accessibilité
- Attribut `alt` pertinent sur chaque image (vide `alt=""` si décorative).
- Contraste suffisant (WCAG AA), focus clavier visible, navigation possible au clavier.
- Les liens et boutons ont un texte explicite.

### Images
- Formats web légers (WebP ou JPG compressé), noms de fichiers en minuscules sans espaces ni accents.
- Afficher des images à la bonne taille, pas les originaux :
  - galerie Interests : deux versions recadrées en 3:4 dans `img/interest/gallery/`, `nom-600.webp` et `nom-800.webp` ;
  - projets : une couverture légère `nom-card.webp` (800 px de large), indiquée dans `cover` dans `main.js`.

## Façon de travailler

- Faire des changements ciblés : ne pas réécrire ce qui n'est pas concerné par la demande.
- Avant d'ajouter une nouvelle page, une bibliothèque ou de changer la structure, me demander.
- Ne jamais inventer d'informations personnelles (expériences, diplômes, dates, coordonnées) : utiliser un texte provisoire clairement marqué `[TODO: ...]` et me le signaler.
- Après une modification visible, vérifier le rendu sur ordinateur **et** sur mobile.
- Commits courts et descriptifs en anglais, à l'impératif (ex. « Add projects section to portfolio »).
