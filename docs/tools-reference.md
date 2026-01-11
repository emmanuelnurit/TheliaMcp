# TheliaMcp - Référence des Tools

Cette documentation détaille tous les Tools MCP disponibles dans le module TheliaMcp.

## Conventions

### Format de réponse

Tous les tools retournent une réponse JSON avec cette structure :

**Succès :**
```json
{
  "success": true,
  "data": { ... },
  "message": "Optional message"
}
```

**Erreur :**
```json
{
  "success": false,
  "error": {
    "code": "ERROR_CODE",
    "message": "Description de l'erreur"
  }
}
```

### Paramètres communs

| Paramètre | Type | Description |
|-----------|------|-------------|
| `locale` | string | Locale pour les traductions (défaut: `en_US`) |
| `limit` | integer | Nombre max de résultats (défaut: 20, max: 100) |
| `offset` | integer | Décalage pour pagination (défaut: 0) |

---

## Catalogue

### product_search

Recherche de produits avec filtres multiples.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `query` | string | Non | Recherche dans titre et référence |
| `category_id` | integer | Non | Filtrer par catégorie |
| `brand_id` | integer | Non | Filtrer par marque |
| `visible` | boolean | Non | Filtrer par visibilité |
| `limit` | integer | Non | Max résultats (défaut: 20) |
| `offset` | integer | Non | Pagination |
| `locale` | string | Non | Locale (défaut: en_US) |

**Exemple d'appel :**
```json
{
  "name": "product_search",
  "arguments": {
    "query": "t-shirt",
    "category_id": 5,
    "visible": true,
    "limit": 10
  }
}
```

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "products": [
      {
        "id": 42,
        "ref": "TSHIRT-001",
        "title": "T-shirt coton bio",
        "visible": true,
        "brand_id": 3,
        "default_price": 29.90,
        "default_promo_price": null,
        "is_promo": false
      }
    ],
    "count": 1
  }
}
```

---

### product_get

Récupère les détails complets d'un produit.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `product_id` | integer | **Oui** | ID du produit |
| `locale` | string | Non | Locale (défaut: en_US) |

**Exemple d'appel :**
```json
{
  "name": "product_get",
  "arguments": {
    "product_id": 42,
    "locale": "fr_FR"
  }
}
```

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "product": {
      "id": 42,
      "ref": "TSHIRT-001",
      "title": "T-shirt coton bio",
      "description": "Description longue...",
      "chapo": "Accroche courte",
      "postscriptum": "Note de bas de page",
      "visible": true,
      "virtual": false,
      "brand_id": 3,
      "categories": [
        {"id": 5, "title": "Vêtements", "is_default": true},
        {"id": 12, "title": "T-shirts", "is_default": false}
      ],
      "variants": [
        {
          "id": 101,
          "ref": "TSHIRT-001-S-BLU",
          "ean": "3760123456789",
          "quantity": 25,
          "price": 29.90,
          "promo_price": null,
          "is_promo": false,
          "is_new": true,
          "weight": 0.2,
          "is_default": true,
          "attributes": [
            {"attribute": "Taille", "value": "S"},
            {"attribute": "Couleur", "value": "Bleu"}
          ]
        }
      ],
      "features": [
        {"feature": "Matière", "value": "100% coton bio"},
        {"feature": "Origine", "value": "France"}
      ],
      "images": [
        {"id": 1, "file": "tshirt-001.jpg", "position": 1}
      ],
      "created_at": "2024-01-15T10:30:00+00:00",
      "updated_at": "2024-06-20T14:22:00+00:00"
    }
  }
}
```

---

### product_create

Crée un nouveau produit.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `ref` | string | **Oui** | Référence unique |
| `title` | string | **Oui** | Titre du produit |
| `category_id` | integer | **Oui** | Catégorie par défaut |
| `price` | number | **Oui** | Prix HT |
| `description` | string | Non | Description longue |
| `chapo` | string | Non | Accroche |
| `visible` | boolean | Non | Visible (défaut: true) |
| `brand_id` | integer | Non | ID de la marque |
| `tax_rule_id` | integer | Non | Règle de taxe |
| `locale` | string | Non | Locale pour les textes |

**Exemple d'appel :**
```json
{
  "name": "product_create",
  "arguments": {
    "ref": "NEW-PROD-001",
    "title": "Nouveau produit",
    "category_id": 5,
    "price": 49.90,
    "description": "Un super produit",
    "visible": true,
    "locale": "fr_FR"
  }
}
```

---

### product_update

Modifie un produit existant.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `product_id` | integer | **Oui** | ID du produit |
| `title` | string | Non | Nouveau titre |
| `description` | string | Non | Nouvelle description |
| `chapo` | string | Non | Nouvelle accroche |
| `visible` | boolean | Non | Visibilité |
| `brand_id` | integer | Non | ID de marque |
| `locale` | string | Non | Locale pour les textes |

---

### product_stock_update

Met à jour le stock d'une déclinaison produit.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `pse_id` | integer | **Oui** | ID de la déclinaison (PSE) |
| `quantity` | integer | **Oui** | Quantité |
| `action` | string | Non | `set` (défaut), `add`, ou `subtract` |

**Exemple d'appel :**
```json
{
  "name": "product_stock_update",
  "arguments": {
    "pse_id": 101,
    "quantity": 10,
    "action": "add"
  }
}
```

---

### category_list

Liste les catégories avec hiérarchie optionnelle.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `parent_id` | integer | Non | ID parent (0 = racine) |
| `visible` | boolean | Non | Filtrer par visibilité |
| `depth` | integer | Non | Profondeur max (défaut: 99) |
| `locale` | string | Non | Locale |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "categories": [
      {
        "id": 1,
        "title": "Vêtements",
        "visible": true,
        "position": 1,
        "children": [
          {"id": 5, "title": "T-shirts", "visible": true, "position": 1},
          {"id": 6, "title": "Pantalons", "visible": true, "position": 2}
        ]
      }
    ],
    "count": 3
  }
}
```

---

### category_get

Détails d'une catégorie.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `category_id` | integer | **Oui** | ID de la catégorie |
| `locale` | string | Non | Locale |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "category": {
      "id": 5,
      "title": "T-shirts",
      "description": "Tous nos t-shirts",
      "chapo": "Collection t-shirts",
      "visible": true,
      "position": 1,
      "parent_id": 1,
      "path": [
        {"id": 1, "title": "Vêtements"}
      ],
      "product_count": 42,
      "created_at": "2024-01-01T00:00:00+00:00"
    }
  }
}
```

---

### category_create

Crée une nouvelle catégorie.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `title` | string | **Oui** | Titre |
| `parent_id` | integer | Non | Parent (0 = racine) |
| `visible` | boolean | Non | Visible (défaut: true) |
| `description` | string | Non | Description |
| `locale` | string | Non | Locale |

---

### brand_list

Liste toutes les marques.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `visible` | boolean | Non | Filtrer par visibilité |
| `limit` | integer | Non | Max résultats (défaut: 50) |
| `locale` | string | Non | Locale |

---

### brand_get

Détails d'une marque.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `brand_id` | integer | **Oui** | ID de la marque |
| `locale` | string | Non | Locale |

---

### attribute_list

Liste les attributs produit (taille, couleur...).

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `locale` | string | Non | Locale |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "attributes": [
      {
        "id": 1,
        "title": "Couleur",
        "values": [
          {"id": 1, "title": "Rouge"},
          {"id": 2, "title": "Bleu"},
          {"id": 3, "title": "Vert"}
        ]
      },
      {
        "id": 2,
        "title": "Taille",
        "values": [
          {"id": 4, "title": "S"},
          {"id": 5, "title": "M"},
          {"id": 6, "title": "L"}
        ]
      }
    ]
  }
}
```

---

### feature_list

Liste les caractéristiques produit.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `locale` | string | Non | Locale |

---

## Commerce

### customer_search

Recherche de clients.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `query` | string | Non | Recherche dans email, nom, prénom |
| `email` | string | Non | Email exact |
| `limit` | integer | Non | Max résultats |
| `offset` | integer | Non | Pagination |

---

### customer_get

Détails d'un client avec adresses et résumé commandes.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `customer_id` | integer | **Oui** | ID du client |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "customer": {
      "id": 42,
      "ref": "CUS-00042",
      "email": "jean@example.fr",
      "firstname": "Jean",
      "lastname": "Dupont",
      "newsletter": true,
      "discount": 0,
      "addresses": [
        {
          "id": 1,
          "label": "Domicile",
          "firstname": "Jean",
          "lastname": "Dupont",
          "address1": "123 rue Example",
          "zipcode": "75001",
          "city": "Paris",
          "country_id": 64,
          "is_default": true
        }
      ],
      "order_count": 5,
      "total_spent": 459.50,
      "created_at": "2023-06-15T10:00:00+00:00"
    }
  }
}
```

---

### customer_create

Crée un nouveau client.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `email` | string | **Oui** | Email unique |
| `firstname` | string | **Oui** | Prénom |
| `lastname` | string | **Oui** | Nom |
| `password` | string | **Oui** | Mot de passe |
| `title_id` | integer | Non | Civilité |
| `newsletter` | boolean | Non | Inscription newsletter |

---

### customer_update

Modifie un client.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `customer_id` | integer | **Oui** | ID du client |
| `firstname` | string | Non | Prénom |
| `lastname` | string | Non | Nom |
| `email` | string | Non | Email |
| `newsletter` | boolean | Non | Newsletter |
| `discount` | number | Non | Remise permanente (%) |

---

### order_list

Liste les commandes avec filtres.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `status_id` | integer | Non | Filtrer par statut |
| `customer_id` | integer | Non | Filtrer par client |
| `date_from` | string | Non | Date début (ISO 8601) |
| `date_to` | string | Non | Date fin (ISO 8601) |
| `limit` | integer | Non | Max résultats |
| `offset` | integer | Non | Pagination |

**Statuts commande Thelia :**
- `1` : Non payée
- `2` : Payée
- `3` : En cours de traitement
- `4` : Envoyée
- `5` : Annulée
- `6` : Remboursée

---

### order_get

Détails complets d'une commande.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `order_id` | integer | **Oui** | ID de la commande |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "order": {
      "id": 1234,
      "ref": "ORD-001234",
      "customer_id": 42,
      "status_id": 2,
      "currency_code": "EUR",
      "total_amount": 89.90,
      "postage": 5.90,
      "discount": 0,
      "items": [
        {
          "id": 1,
          "product_ref": "TSHIRT-001",
          "title": "T-shirt coton bio - S - Bleu",
          "quantity": 2,
          "price": 29.90,
          "was_in_promo": false
        }
      ],
      "delivery_address": {
        "firstname": "Jean",
        "lastname": "Dupont",
        "address1": "123 rue Example",
        "zipcode": "75001",
        "city": "Paris"
      },
      "created_at": "2024-06-20T14:30:00+00:00"
    }
  }
}
```

---

### order_status_update

Change le statut d'une commande.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `order_id` | integer | **Oui** | ID de la commande |
| `status_id` | integer | **Oui** | Nouveau statut |

---

### cart_get

Récupère le contenu d'un panier.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `cart_id` | integer | Non* | ID du panier |
| `customer_id` | integer | Non* | ID du client |

*Un des deux paramètres est requis.

---

### address_list

Liste les adresses d'un client.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `customer_id` | integer | **Oui** | ID du client |

---

### coupon_list

Liste les codes promo.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `active_only` | boolean | Non | Seulement les actifs |
| `limit` | integer | Non | Max résultats |

---

### coupon_get

Détails d'un coupon.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `coupon_id` | integer | Non* | ID du coupon |
| `code` | string | Non* | Code du coupon |

*Un des deux paramètres est requis.

---

### coupon_create

Crée un code promo.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `code` | string | **Oui** | Code unique |
| `title` | string | **Oui** | Titre descriptif |
| `type` | string | **Oui** | `fixed` ou `percentage` |
| `amount` | number | **Oui** | Montant ou pourcentage |
| `start_date` | string | Non | Date début (ISO 8601) |
| `end_date` | string | Non | Date fin (ISO 8601) |
| `max_usage` | integer | Non | Nombre max d'utilisations |
| `per_customer_usage` | integer | Non | Max par client |

---

### stats_sales

Statistiques de ventes.

**Paramètres :**

| Nom | Type | Requis | Description |
|-----|------|--------|-------------|
| `period` | string | Non | `day`, `week`, `month` |
| `date_from` | string | Non | Date début |
| `date_to` | string | Non | Date fin |

**Exemple de réponse :**
```json
{
  "success": true,
  "data": {
    "period": "week",
    "revenue": 1250.80,
    "orders": 15,
    "average_order": 83.39,
    "new_customers": 3,
    "top_products": [
      {"id": 42, "title": "T-shirt coton bio", "quantity": 12}
    ]
  }
}
```
