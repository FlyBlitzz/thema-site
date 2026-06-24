# Modifications CSS — user.css (à faire dans les 2 templates)

## Contexte
Objectif : forcer l’affichage des deux menus **MaximenuCK** (menu gris + menu vert) en **deux lignes** dans le header, au lieu d’avoir le second menu aligné à droite sur la même ligne.

---

## 1) Empilement et containment des menus dans `.grid-child.container-nav`
**Zone :** vers ligne ~3062

### Changement effectué
Ajout de propriétés dans le sélecteur :

```css
.grid-child.container-nav {
  float: none;
  display: flow-root;
  width: 100%;
}
```

### Remarque
`display: flow-root;` sert à “contenir” les éléments flottants éventuels à l’intérieur du container, pour éviter l’effondrement de hauteur du bloc.

---

## 2) Forcer chaque `<nav.maximenuck>` à occuper une ligne
**Zone :** juste après, vers ligne ~3069

### Ajout effectué
```css
.grid-child.container-nav > nav.maximenuck {
  display: block !important;
  width: 100% !important;
}
```

### Effet attendu
Chaque menu (`<nav class="maximenuck"> ...`) est rendu comme un bloc prenant 100% de la largeur → les menus s’empilent verticalement.

---

## 3) Ajustement du padding du header (pour éviter recouvrement avec le trait gris)
**Sélecteur :** `header.header.container-header.full-width`  
**Zone :** vers ligne ~3098

### Modification effectuée (avant → après)
```css
/* Avant */
padding: 10px 0 58px 0;

/* Après */
padding: 10px 0 63px 0;
```

### Raison
Augmenter légèrement l’espace bas du header afin d’éviter la superposition/masquage visuel (notamment avec la ligne grise sous le header) après ajout d’une 2ᵉ ligne de navigation.