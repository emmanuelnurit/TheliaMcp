# TheliaMcp - Référence des Resources

Les Resources MCP fournissent un contexte permanent à l'assistant IA. Contrairement aux Tools qui effectuent des actions, les Resources exposent des données statiques ou semi-statiques que l'IA peut consulter pour mieux comprendre l'environnement.

## Comment fonctionnent les Resources

1. **Chargement automatique** : Claude peut lire les resources automatiquement au début d'une conversation
2. **Contexte permanent** : Les données restent disponibles pendant toute la session
3. **Lecture seule** : Les resources ne peuvent pas être modifiées via MCP
4. **Format JSON** : Toutes les resources retournent du JSON formaté

## Format de réponse

```json
{
  "uri": "thelia://config/store",
  "mimeType": "application/json",
  "text": "{ ... JSON content ... }"
}
```

---

## Resources disponibles

### thelia://config/store

Configuration générale de la boutique.

**Description :** Informations de base sur la boutique : nom, contact, devises et langues actives.

**Contenu :**

```json
{
  "store_name": "Ma Boutique",
  "store_email": "contact@maboutique.fr",
  "store_description": "Boutique en ligne de vêtements",
  "default_currency": "EUR",
  "currencies": [
    {
      "code": "EUR",
      "symbol": "€",
      "rate": 1,
      "is_default": true
    },
    {
      "code": "USD",
      "symbol": "$",
      "rate": 1.08,
      "is_default": false
    }
  ],
  "languages": [
    {
      "id": 1,
      "code": "fr",
      "locale": "fr_FR",
      "title": "Français",
      "is_default": true
    },
    {
      "id": 2,
      "code": "en",
      "locale": "en_US",
      "title": "English",
      "is_default": false
    }
  ]
}
```

**Cas d'usage :**
- Connaître la devise par défaut pour afficher les prix
- Savoir quelles langues sont disponibles
- Avoir les informations de contact

---

### thelia://config/shipping

Configuration des modules de livraison.

**Description :** Liste des modules de livraison actifs et leurs zones de couverture.

**Contenu :**

```json
{
  "modules": [
    {
      "id": 1,
      "code": "Colissimo",
      "title": "Colissimo",
      "active": true,
      "zones": [
        {"id": 1, "name": "France métropolitaine"},
        {"id": 2, "name": "DOM-TOM"}
      ]
    },
    {
      "id": 2,
      "code": "ChronoRelais",
      "title": "Chronopost en relais",
      "active": true,
      "zones": [
        {"id": 1, "name": "France métropolitaine"}
      ]
    }
  ],
  "default_country_id": 64
}
```

**Cas d'usage :**
- Informer le client des modes de livraison disponibles
- Comprendre la couverture géographique

---

### thelia://config/payment

Configuration des modules de paiement.

**Description :** Liste des modules de paiement actifs.

**Contenu :**

```json
{
  "modules": [
    {
      "id": 1,
      "code": "Paypal",
      "title": "PayPal",
      "active": true,
      "description": "Paiement sécurisé par PayPal"
    },
    {
      "id": 2,
      "code": "Stripe",
      "title": "Carte bancaire",
      "active": true,
      "description": "Paiement par carte via Stripe"
    },
    {
      "id": 3,
      "code": "Cheque",
      "title": "Chèque",
      "active": true,
      "description": "Paiement par chèque"
    }
  ]
}
```

**Cas d'usage :**
- Informer le client des moyens de paiement acceptés
- Aider au choix du mode de paiement

---

### thelia://stats/overview

Vue d'ensemble des statistiques de la boutique.

**Description :** Statistiques de ventes pour aujourd'hui, les 7 derniers jours et les 30 derniers jours.

**Contenu :**

```json
{
  "generated_at": "2024-06-20T15:30:00+00:00",
  "today": {
    "revenue": 289.70,
    "orders": 4,
    "average_order": 72.43,
    "new_customers": 1
  },
  "last_7_days": {
    "revenue": 1847.30,
    "orders": 23,
    "average_order": 80.32,
    "new_customers": 8
  },
  "last_30_days": {
    "revenue": 6523.80,
    "orders": 89,
    "average_order": 73.30,
    "new_customers": 31
  },
  "totals": {
    "products": 156,
    "customers": 1247,
    "orders": 3562
  },
  "pending_orders": 12
}
```

**Cas d'usage :**
- Donner un aperçu rapide de l'activité au gestionnaire
- Identifier les tendances
- Alerter sur les commandes en attente

---

### thelia://catalog/categories

Arborescence complète des catégories.

**Description :** Hiérarchie de toutes les catégories visibles.

**Contenu :**

```json
{
  "categories": [
    {
      "id": 1,
      "title": "Vêtements",
      "children": [
        {
          "id": 5,
          "title": "T-shirts"
        },
        {
          "id": 6,
          "title": "Pantalons"
        },
        {
          "id": 7,
          "title": "Robes",
          "children": [
            {"id": 15, "title": "Robes d'été"},
            {"id": 16, "title": "Robes de soirée"}
          ]
        }
      ]
    },
    {
      "id": 2,
      "title": "Accessoires",
      "children": [
        {"id": 8, "title": "Sacs"},
        {"id": 9, "title": "Ceintures"},
        {"id": 10, "title": "Bijoux"}
      ]
    }
  ],
  "total_count": 12
}
```

**Cas d'usage :**
- Navigation rapide dans le catalogue
- Aider le client à trouver la bonne catégorie
- Comprendre la structure du catalogue

---

### thelia://catalog/brands

Liste de toutes les marques.

**Description :** Toutes les marques visibles de la boutique.

**Contenu :**

```json
{
  "brands": [
    {
      "id": 1,
      "title": "Nike",
      "product_count": 45
    },
    {
      "id": 2,
      "title": "Adidas",
      "product_count": 38
    },
    {
      "id": 3,
      "title": "Puma",
      "product_count": 22
    }
  ],
  "total_count": 3
}
```

**Cas d'usage :**
- Aider le client à filtrer par marque
- Connaître les marques disponibles

---

### thelia://orders/pending

Commandes en attente de traitement.

**Description :** Liste des commandes qui nécessitent une action (non payées, payées en attente d'expédition).

**Contenu :**

```json
{
  "generated_at": "2024-06-20T15:30:00+00:00",
  "orders": [
    {
      "id": 1234,
      "ref": "ORD-001234",
      "status": "Payée",
      "status_id": 2,
      "customer": "Jean Dupont",
      "total": 89.90,
      "created_at": "2024-06-20T10:15:00+00:00",
      "age_hours": 5
    },
    {
      "id": 1232,
      "ref": "ORD-001232",
      "status": "Payée",
      "status_id": 2,
      "customer": "Marie Martin",
      "total": 145.50,
      "created_at": "2024-06-19T16:30:00+00:00",
      "age_hours": 23
    }
  ],
  "summary": {
    "not_paid": 2,
    "paid_pending": 5,
    "processing": 3,
    "total": 10
  }
}
```

**Cas d'usage :**
- Alerter le gestionnaire sur les commandes à traiter
- Prioriser les expéditions
- Relancer les paiements en attente

---

## Utilisation par l'IA

### Lecture automatique

Claude peut lire automatiquement les resources pertinentes au début d'une conversation pour avoir du contexte :

```
Utilisateur: "Comment vont les ventes ?"

Claude: [Lit thelia://stats/overview automatiquement]
"Les ventes vont bien ! Aujourd'hui vous avez fait 289,70€ avec 4 commandes.
Sur les 7 derniers jours, c'est 1847,30€ avec un panier moyen de 80,32€.
Vous avez aussi 12 commandes en attente de traitement."
```

### Lecture explicite

L'utilisateur peut demander explicitement une resource :

```
Utilisateur: "Montre-moi la structure des catégories"

Claude: [Lit thelia://catalog/categories]
"Voici la structure de votre catalogue :
- Vêtements
  - T-shirts
  - Pantalons
  - Robes (Robes d'été, Robes de soirée)
- Accessoires
  - Sacs
  - Ceintures
  - Bijoux"
```

### Combinaison Resources + Tools

Les resources fournissent le contexte, les tools effectuent les actions :

```
Utilisateur: "Ajoute un produit dans la catégorie des t-shirts"

Claude: [Lit thelia://catalog/categories pour trouver l'ID]
"Je vois que la catégorie T-shirts a l'ID 5."

Claude: [Appelle product_create avec category_id=5]
"Produit créé dans la catégorie T-shirts !"
```

---

## Bonnes pratiques

### Pour les développeurs

1. **Cache** : Les resources peuvent être mises en cache car elles changent rarement
2. **Performance** : Optimisez les requêtes SQL pour les resources volumineuses
3. **Fraîcheur** : Incluez un timestamp `generated_at` pour indiquer la fraîcheur des données

### Pour les utilisateurs

1. **Contexte initial** : Les resources sont idéales pour comprendre rapidement l'état de la boutique
2. **Pas de modification** : Pour modifier des données, utilisez les Tools appropriés
3. **Données agrégées** : Les resources fournissent des vues synthétiques, pas des détails complets
