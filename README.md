# TheliaMcp - Serveur MCP pour Thelia

Module Thelia exposant les APIs de la plateforme e-commerce via le protocole **MCP (Model Context Protocol)**, permettant aux assistants IA comme Claude d'interagir directement avec votre boutique.

## Fonctionnalités

- **Serveur MCP complet** compatible Claude Desktop et Claude Code
- **25 Tools** pour gérer catalogue et commerce
- **7 Resources** pour le contexte boutique
- **Transport stdio** pour usage local sécurisé
- **Transport HTTP+SSE** pour accès distant (avec authentification)

## Prérequis

- Thelia 2.6+
- PHP 8.2+
- Extension PHP `pcntl` (recommandée pour gestion des signaux)

## Installation

### 1. Copier le module

```bash
cp -r TheliaMcp /path/to/thelia/local/modules/
```

### 2. Activer le module

```bash
php bin/console module:activate TheliaMcp
```

### 3. Créer les tables (si nécessaire)

```bash
php bin/console propel:model:build
php bin/console thelia:dev:db:diff
```

## Utilisation

### Mode stdio (local)

Le mode par défaut, idéal pour Claude Desktop et Claude Code :

```bash
php bin/console mcp:serve
```

Options :
- `--transport=stdio` (défaut) : Communication via stdin/stdout
- `--debug` : Affiche les messages de debug sur stderr

### Mode HTTP (distant)

Pour un accès distant avec authentification :

```bash
php bin/console mcp:serve --transport=http --port=8080
```

## Configuration Claude Desktop

Ajoutez dans votre fichier `claude_desktop_config.json` :

**macOS** : `~/Library/Application Support/Claude/claude_desktop_config.json`
**Windows** : `%APPDATA%\Claude\claude_desktop_config.json`

```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": ["/chemin/vers/thelia/bin/console", "mcp:serve", "--transport=stdio"]
    }
  }
}
```

### Avec DDEV

Si vous utilisez DDEV pour le développement :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "ddev",
      "args": ["exec", "php", "bin/console", "mcp:serve", "--transport=stdio"],
      "cwd": "/chemin/vers/thelia"
    }
  }
}
```

## Configuration Claude Code

Claude Code détecte automatiquement les serveurs MCP. Vous pouvez aussi ajouter dans `.claude/settings.json` :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": ["bin/console", "mcp:serve"]
    }
  }
}
```

## Tools Disponibles

### Catalogue

| Tool | Description |
|------|-------------|
| `product_search` | Rechercher des produits par titre, référence, catégorie |
| `product_get` | Détails complet d'un produit (variantes, prix, stock) |
| `product_create` | Créer un nouveau produit |
| `product_update` | Modifier un produit existant |
| `product_stock_update` | Mettre à jour le stock d'une déclinaison |
| `category_list` | Lister les catégories (hiérarchie) |
| `category_get` | Détails d'une catégorie |
| `category_create` | Créer une catégorie |
| `brand_list` | Lister les marques |
| `brand_get` | Détails d'une marque |
| `attribute_list` | Lister les attributs (couleur, taille...) |
| `feature_list` | Lister les caractéristiques |

### Commerce

| Tool | Description |
|------|-------------|
| `customer_search` | Rechercher des clients |
| `customer_get` | Détails d'un client (adresses, commandes) |
| `customer_create` | Créer un client |
| `customer_update` | Modifier un client |
| `order_list` | Lister les commandes (filtres: statut, date, client) |
| `order_get` | Détails d'une commande (articles, adresses) |
| `order_status_update` | Changer le statut d'une commande |
| `cart_get` | Voir le contenu d'un panier |
| `address_list` | Adresses d'un client |
| `coupon_list` | Lister les codes promo |
| `coupon_get` | Détails d'un coupon |
| `coupon_create` | Créer un code promo |
| `stats_sales` | Statistiques de ventes |

## Resources Disponibles

Les resources fournissent du contexte permanent à l'IA :

| URI | Description |
|-----|-------------|
| `thelia://config/store` | Configuration boutique (nom, devise, langues) |
| `thelia://config/shipping` | Modules de livraison actifs |
| `thelia://config/payment` | Modules de paiement actifs |
| `thelia://stats/overview` | Statistiques (CA jour/semaine/mois) |
| `thelia://catalog/categories` | Arborescence complète des catégories |
| `thelia://catalog/brands` | Liste des marques |
| `thelia://orders/pending` | Commandes en attente de traitement |

## Exemples d'utilisation

Une fois configuré, vous pouvez demander à Claude :

### Gestion du catalogue

> "Montre-moi les 10 derniers produits ajoutés"

> "Quel est le stock du produit REF-12345 ?"

> "Crée un nouveau produit 'T-shirt été' dans la catégorie Vêtements à 29.90€"

### Gestion des commandes

> "Liste les commandes en attente de paiement"

> "Donne-moi les détails de la commande #1234"

> "Quelles sont les ventes de cette semaine ?"

### Gestion clients

> "Trouve le client avec l'email jean@exemple.fr"

> "Combien de commandes a passé le client #42 ?"

## Sécurité

### Mode stdio

En mode stdio, le serveur est lancé localement par l'utilisateur. Aucune authentification n'est requise car l'accès est implicitement autorisé.

### Mode HTTP

En mode HTTP, l'authentification est obligatoire :

1. **Clé API** : Créez une clé dans le backoffice Thelia (Modules > TheliaMcp)
2. **Header** : `Authorization: Bearer votre-cle-api`

### Permissions

Chaque clé API peut avoir des permissions limitées :
- **Lecture seule** : Consultation uniquement
- **Lecture + Écriture** : Création et modification (pas de suppression)
- **Par domaine** : Catalogue seul, Commerce seul, ou les deux

### Logging

Toutes les opérations d'écriture sont loguées avec :
- Timestamp
- Tool appelé
- Clé API utilisée
- Paramètres
- Résultat

Consultez les logs dans le backoffice : Modules > TheliaMcp > Logs

## Dépannage

### Le serveur ne démarre pas

```bash
# Vérifier que le module est activé
php bin/console module:list | grep TheliaMcp

# Vérifier les erreurs
php bin/console mcp:serve --debug 2>&1
```

### Claude Desktop ne voit pas le serveur

1. Vérifiez le chemin dans `claude_desktop_config.json`
2. Testez la commande manuellement :
   ```bash
   echo '{"jsonrpc":"2.0","method":"initialize","params":{},"id":1}' | php bin/console mcp:serve
   ```
3. Redémarrez Claude Desktop

### Erreur "Tool not found"

Vérifiez que le module est bien activé et que les tables sont créées :

```bash
php bin/console module:refresh
php bin/console cache:clear
```

### Timeout sur les requêtes

Le serveur a un timeout par défaut de 30 secondes. Pour les opérations longues, augmentez le timeout PHP ou utilisez des filtres pour limiter les résultats.

## Développement

### Ajouter un nouveau Tool

1. Créez une classe dans `Mcp/Tool/` implémentant `ToolInterface`
2. Enregistrez-la dans `McpServerCommand::buildToolRegistry()`

```php
<?php

namespace TheliaMcp\Mcp\Tool\Custom;

use TheliaMcp\Mcp\Tool\AbstractTool;
use TheliaMcp\Mcp\Tool\AccessLevel;
use TheliaMcp\Mcp\Tool\Domain;

class MyCustomTool extends AbstractTool
{
    public function getName(): string
    {
        return 'my_custom_tool';
    }

    public function getDescription(): string
    {
        return 'Description pour l\'IA';
    }

    public function getInputSchema(): array
    {
        return [
            'type' => 'object',
            'properties' => [
                'param1' => ['type' => 'string', 'description' => '...'],
            ],
            'required' => ['param1'],
        ];
    }

    public function getAccessLevel(): AccessLevel
    {
        return AccessLevel::READ;
    }

    public function getDomain(): Domain
    {
        return Domain::CATALOG;
    }

    public function execute(array $params): array
    {
        // Votre logique ici
        return $this->success(['result' => 'ok']);
    }
}
```

### Ajouter une nouvelle Resource

1. Créez une classe dans `Mcp/Resource/` implémentant `ResourceInterface`
2. Enregistrez-la dans `McpServerCommand::buildResourceRegistry()`

## Licence

MIT License - Voir LICENSE

## Support

- Documentation Thelia : https://doc.thelia.net
- Issues : https://github.com/votre-repo/TheliaMcp/issues
