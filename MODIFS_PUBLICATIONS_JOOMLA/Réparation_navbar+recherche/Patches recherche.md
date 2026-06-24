# PATCHES.md — Correctifs `castAsChar()` (Joomla / MySQLi)

## Contexte
Sur cette instance, plusieurs plugins du groupe `search` appelaient la méthode :

- `Joomla\Database\Mysqli\MysqliQuery::castAsChar()`

Or cette méthode n’est pas disponible avec le driver **MySQLi** dans la version Joomla utilisée, ce qui provoquait une erreur fatale lors d’une recherche (`com_remsearch`).

## Principe du patch
Remplacement des appels directs à `castAsChar()` par un fallback compatible :

- si `castAsChar()` existe → on l’utilise
- sinon → on remplace par `CAST(... AS CHAR)` (ou par le champ brut `a.id` / `c.id` selon le cas)

---

## 1) `plugins/search/categories/categories.php`
- **Ligne ~151**
  - Avant :
    ```php
    $a_id = $query->castAsChar('a.id');
    ```
  - Après :
    ```php
    $a_id = method_exists($query, 'castAsChar') ? $query->castAsChar('a.id') : 'CAST(a.id AS CHAR)';
    ```

---

## 2) `plugins/search/contacts/contacts.php`

### 2.1 Cast sur `a.id`
- **Ligne ~127**
  - Avant :
    ```php
    $a_id = $query->castAsChar('a.id');
    ```
  - Après :
    ```php
    $a_id = method_exists($query, 'castAsChar') ? $query->castAsChar('a.id') : 'CAST(a.id AS CHAR)';
    ```

### 2.2 Cast sur `c.id`
- **Ligne ~141**
  - Avant :
    ```php
    $c_id = $query->castAsChar('c.id');
    ```
  - Après :
    ```php
    $c_id = method_exists($query, 'castAsChar') ? $query->castAsChar('c.id') : 'c.id';
    ```

---

## 3) `plugins/search/content/content.php`

### 3.1 Cast sur `a.id`
- **Lignes ~251 et ~317**
  - Avant :
    ```php
    $a_id = $query->castAsChar('a.id');
    ```
  - Après :
    ```php
    $a_id = method_exists($query, 'castAsChar') ? $query->castAsChar('a.id') : 'a.id';
    ```

### 3.2 Cast sur `c.id`
- **Lignes ~259 et ~325**
  - Avant :
    ```php
    $c_id = $query->castAsChar('c.id');
    ```
  - Après :
    ```php
    $c_id = method_exists($query, 'castAsChar') ? $query->castAsChar('c.id') : 'c.id';
    ```

### 3.3 Cast dans sous-requêtes (`$subQuery`)
- **Lignes ~128 et ~176**
  - Avant :
    ```php
    $wheres2[] = $subQuery->castAsChar('a.id') . ' IN( ' . (string) $subQuery . ')';
    ```
  - Après :
    ```php
    $wheres2[] = (method_exists($subQuery, 'castAsChar') ? $subQuery->castAsChar('a.id') : 'CAST(a.id AS CHAR)') . ' IN( ' . (string) $subQuery . ')';
    ```

- **Ligne ~209**
  - Avant :
    ```php
    $wheres[] = $subQuery->castAsChar('a.id') . ' IN( ' . (string) $subQuery . ')';
    ```
  - Après :
    ```php
    $wheres[] = (method_exists($subQuery, 'castAsChar') ? $subQuery->castAsChar('a.id') : 'CAST(a.id AS CHAR)') . ' IN( ' . (string) $subQuery . ')';
    ```

---

## 4) `plugins/search/newsfeeds/newsfeeds.php`
- **Ligne ~150**
  - Avant :
    ```php
    $a_id = $query->castAsChar('a.id');
    ```
  - Après :
    ```php
    $a_id = method_exists($query, 'castAsChar') ? $query->castAsChar('a.id') : 'CAST(a.id AS CHAR)';
    ```

- **Ligne ~158**
  - Avant :
    ```php
    $c_id = $query->castAsChar('c.id');
    ```
  - Après :
    ```php
    $c_id = method_exists($query, 'castAsChar') ? $query->castAsChar('c.id') : 'CAST(c.id AS CHAR)';
    ```

---

## 5) `plugins/search/tags/tags.php`
- **Ligne ~115**
  - Avant :
    ```php
    $a_id = $query->castAsChar('a.id');
    ```
  - Après :
    ```php
    $a_id = method_exists($query, 'castAsChar') ? $query->castAsChar('a.id') : 'CAST(a.id AS CHAR)';
    ```

---

## Notes
- Les numéros de ligne sont indicatifs (`~`) et peuvent varier selon la version du code.
- Après patch, vider le cache Joomla si nécessaire.