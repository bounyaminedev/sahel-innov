# Design system — Sahel Innov

Ce document décrit l’identité visuelle et les composants Blade réutilisables de l’interface
Sahel Innov. L’Objectif est un rendu sobre, moderne et lisible, adapté à une utilisation dès
360 px de largeur, sans dépendance supplémentaire.

## 1. Principes

- Interface entièrement en français, rendue côté serveur avec Blade et Tailwind CSS.
- Style sobre : beaucoup d’espace, bordures fines, ombres légères, pas d’effet superflu.
- Une seule couleur principale : le **vert profond**. Une seule couleur d’accent : l’**ocre**.
- Fond clair et chaleureux, texte très sombre pour garantir le contraste.
- Composants réutilisables uniquement présentationnels : aucune logique métier dans les vues.
- Accessibilité : libellés explicites, focus visible, contraste WCAG AA, cibles tactiles
  confortables et mise en page utilisable à partir de 360 px.

## 2. Palette

| Rôle | Couleur | Classes Tailwind principales | Usage |
|------|---------|------------------------------|-------|
| Vert profond principal | `#065f46` / `#064e3b` / `#022c22` | `emerald-800`, `emerald-900`, `emerald-950` | En-tête, boutons principaux, liens actifs |
| Vert clair de soutien | `#ecfdf5` / `#d1fae5` | `emerald-50`, `emerald-100`, `emerald-200` | Alertes de succès, badge « Validé » |
| Ocre / ambre (accent) | `#f59e0b` / `#d97706` / `#92400e` | `amber-500`, `amber-600`, `amber-800`, `amber-900` | Filet de l’en-tête, bouton d’accent, badge « Soumis » |
| Fond clair | `#fafaf9` | `stone-50` | Fond général de l’application |
| Surface | `#ffffff` | `white` | Cartes, champs, en-tête de page |
| Bordures | `#e7e5e4` / `#d6d3d1` | `stone-200`, `stone-300` | Séparateurs, contours de cartes et champs |
| Texte principal | `#0f172a` | `slate-900` | Titres et contenu principal |
| Texte secondaire | `#475569` / `#64748b` | `slate-600`, `slate-500` | Aides, métadonnées |
| Rouge de rejet | `#b91c1c` / `#fee2e2` | `red-700`, `red-100` | Badge « Rejeté », alertes d’erreur |
| Gris brouillon | `#334155` / `#f1f5f9` | `slate-700`, `slate-100` | Badge « Brouillon » |

Règles d’usage :

- Le vert profond est la couleur d’action principale ; l’ocre est réservé aux accents et aux
  points d’attention, jamais à de grands blocs de texte.
- Les textes colorés restent sur des fonds très clairs ou sur le vert profond avec du texte blanc.
- Les bordures et séparateurs restent discrets (`stone-200`).

## 3. Typographie et espacements

- Police : `Instrument Sans` (déjà configurée dans `resources/css/app.css`).
- Titre de page : `text-2xl font-semibold tracking-tight text-slate-900`.
- Titre de carte : `text-lg font-semibold text-slate-900`.
- Texte courant : `text-sm text-slate-600` ou `text-base`.
- Libellés de formulaire : `text-sm font-medium text-slate-800`.
- Conteneur principal : `mx-auto w-full max-w-5xl px-4 sm:px-6`.
- Rythme vertical : `space-y-4` à `space-y-6` entre les blocs.
- Arrondis : `rounded-lg` pour les boutons et champs, `rounded-xl` pour les cartes et alertes.
- Ombres : `shadow-sm` uniquement, pour garder un rendu sobre.

## 4. Navigation et responsive

L’en-tête est un bandeau vert profond avec un filet ocre en bas. La navigation s’adapte au rôle :

| Rôle | Liens affichés |
|------|----------------|
| Visiteur | `Connexion`, `Créer un compte` (bouton d’accent) |
| Porteur | `Mes projets`, `Se déconnecter` |
| Administrateur | `Administration des projets`, `Administration des comptes` (si la route existe), `Se déconnecter` |
| Mentor | `Se déconnecter` |

Règles responsive :

- À partir de 360 px, les éléments de l’en-tête s’enroulent sur plusieurs lignes sans
  débordement horizontal.
- Les boutons principaux occupent toute la largeur sur mobile (`w-full sm:w-auto`).
- Les listes de projets et de cartes s’empilent en une colonne sur mobile.
- Les longs titres, résumés et motifs utilisent `break-words` et `whitespace-pre-line`.

## 5. Composants Blade réutilisables

Tous les composants sont dans `resources/views/components/`. Ils acceptent des attributs HTML
supplémentaires grâce à `$attributes`.

### Bouton — `<x-button>`

Fichier : `resources/views/components/button.blade.php`

| Prop | Valeurs | Défaut | Description |
|------|---------|--------|-------------|
| `href` | URL | `null` | Rend un `<a>` si renseigné, sinon un `<button>` |
| `type` | `button`, `submit`, `reset` | `button` | Type du bouton |
| `variant` | `primary`, `secondary`, `accent`, `danger`, `ghost`, `inverse` | `primary` | Style visuel |
| `size` | `sm`, `md`, `lg` | `md` | Taille |

Exemples :

```blade
<x-button :href="route('projets.create')">Créer un projet</x-button>

<x-button type="submit" variant="secondary" size="sm">Voir le détail</x-button>
```

- `primary` : vert profond, action principale.
- `secondary` : fond blanc bordé, action secondaire.
- `accent` : ocre, réservé aux appels à l’action mis en avant (inscription).
- `danger` : rouge, action destructive.
- `ghost` : transparent, action discrète.
- `inverse` : texte clair pour l’en-tête vert profond.

### Champ — `<x-field>`

Fichier : `resources/views/components/field.blade.php`

| Prop | Valeurs | Défaut | Description |
|------|---------|--------|-------------|
| `name` | chaîne | requis | Nom du champ et clé d’erreur |
| `label` | chaîne | requis | Libellé affiché |
| `type` | `text`, `email`, `password`, `textarea`, `select`, etc. | `text` | Type de contrôle |
| `value` | chaîne / nombre | `null` | Valeur initiale (hors mot de passe) |
| `required` | booléen | `false` | Ajoute `required` et un astérisque visuel |
| `rows` | entier | `3` | Lignes pour un textarea |
| `options` | tableau / collection clé → libellé | `[]` | Options pour un select |
| `placeholder` | chaîne | `null` | Option vide ou attribut placeholder |
| `hint` | chaîne | `null` | Texte d’aide sous le champ |

Le composant réinjecte `old()`, affiche les erreurs françaises avec `aria-invalid` et
`aria-describedby`, et ne réinjecte jamais les mots de passe.

### Carte — `<x-card>`

Fichier : `resources/views/components/card.blade.php`

| Prop / slot | Description |
|-------------|-------------|
| `title` | Titre optionnel de l’en-tête |
| `subtitle` | Sous-titre optionnel de l’en-tête |
| `padding` | Classe de padding du corps (défaut `p-5 sm:p-6`) |
| `$slot` | Contenu principal |
| `$actions` | Actions optionnelles à droite de l’en-tête |
| `$footer` | Pied de carte optionnel |

### Badge de statut — `<x-status-badge>`

Fichier : `resources/views/components/status-badge.blade.php`

| Prop | Description |
|------|-------------|
| `statut` | Valeur stockée : `brouillon`, `soumis`, `valide`, `rejete` |
| `libelle` | Libellé affiché optionnel (sinon libellé français par défaut) |

Correspondances imposées :

| Statut | Couleur | Classes principales |
|--------|---------|---------------------|
| `brouillon` | Gris | `bg-slate-100 text-slate-700 ring-slate-200` |
| `soumis` | Ambre | `bg-amber-100 text-amber-900 ring-amber-200` |
| `valide` | Vert | `bg-emerald-100 text-emerald-900 ring-emerald-200` |
| `rejete` | Rouge | `bg-red-100 text-red-900 ring-red-200` |

```blade
<x-status-badge :statut="$projet->statut" :libelle="$projet->libelleStatut()" />
```

### Message d’alerte — `<x-alert>`

Fichier : `resources/views/components/alert.blade.php`

| Prop | Valeurs | Défaut | Description |
|------|---------|--------|-------------|
| `type` | `success`, `error`, `warning`, `info` | `info` | Style et rôle ARIA |
| `title` | chaîne | `null` | Titre optionnel en gras |

- `success` et `info` utilisent `role="status"`.
- `error` et `warning` utilisent `role="alert"`.
- Le contenu peut être du texte simple ou une liste HTML.

```blade
<x-alert type="success">Projet modifié.</x-alert>

<x-alert type="error" title="Motif de rejet">
    {{ $projet->motif_rejet }}
</x-alert>
```

## 6. Accessibilité

- Chaque champ possède un `<label for>` associé et un `id` unique.
- Les erreurs sont annoncées avec `role="alert"` et reliées au champ concerné.
- Les boutons et liens ont un état de focus visible (`focus-visible:ring-2`).
- Un lien d’évitement « Aller au contenu » est présent dans le layout.
- Les statuts ne reposent pas uniquement sur la couleur : le libellé français est toujours affiché.
- Les textes secondaires gardent un contraste suffisant sur fond clair (`slate-600` sur blanc/fond
  clair) et le texte clair de l’en-tête reste sur `emerald-950`.

## 7. Application aux vues

Le design system est appliqué à l’ensemble des vues applicatives existantes, sans modification
de la logique :

- layout global et navigation selon le rôle (`layouts/app.blade.php`) ;
- liste des projets du porteur (`projets/index.blade.php`) ;
- authentification (`auth/login.blade.php`, `auth/register.blade.php`) ;
- création, modification et détail d’un projet (`projets/create.blade.php`,
  `projets/edit.blade.php`, `projets/show.blade.php`) ;
- administration des projets soumis (`admin/projets/index.blade.php`) ;
- vue d’accueil de secours (`welcome.blade.php`).

Toute nouvelle vue doit réutiliser les composants `x-button`, `x-field`, `x-card`,
`x-status-badge` et `x-alert` définis ci-dessus.
