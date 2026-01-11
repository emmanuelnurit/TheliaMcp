# Configuration de Claude Desktop avec TheliaMcp

Ce guide vous accompagne dans la configuration de Claude Desktop pour utiliser le serveur MCP Thelia.

## Prérequis

- Claude Desktop installé ([télécharger](https://claude.ai/download))
- Module TheliaMcp activé dans Thelia
- PHP accessible en ligne de commande

## Étape 1 : Localiser le fichier de configuration

Le fichier de configuration Claude Desktop se trouve à :

| Système | Chemin |
|---------|--------|
| **macOS** | `~/Library/Application Support/Claude/claude_desktop_config.json` |
| **Windows** | `%APPDATA%\Claude\claude_desktop_config.json` |
| **Linux** | `~/.config/Claude/claude_desktop_config.json` |

Si le fichier n'existe pas, créez-le.

## Étape 2 : Configuration de base

### Installation PHP standard

Si PHP est installé directement sur votre système :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": [
        "/chemin/complet/vers/thelia/bin/console",
        "mcp:serve",
        "--transport=stdio"
      ]
    }
  }
}
```

**Exemple macOS/Linux :**
```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": [
        "/Applications/Sites/Thelia2.6/bin/console",
        "mcp:serve",
        "--transport=stdio"
      ]
    }
  }
}
```

**Exemple Windows :**
```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": [
        "C:\\xampp\\htdocs\\thelia\\bin\\console",
        "mcp:serve",
        "--transport=stdio"
      ]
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
      "args": [
        "exec",
        "php",
        "bin/console",
        "mcp:serve",
        "--transport=stdio"
      ],
      "cwd": "/Applications/Sites/Thelia2.6"
    }
  }
}
```

### Avec Docker

Si Thelia tourne dans un container Docker :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "docker",
      "args": [
        "exec",
        "-i",
        "thelia-php",
        "php",
        "bin/console",
        "mcp:serve",
        "--transport=stdio"
      ]
    }
  }
}
```

### Avec Laravel Valet (macOS)

```json
{
  "mcpServers": {
    "thelia": {
      "command": "/usr/local/bin/php",
      "args": [
        "/Users/votre-user/Sites/thelia/bin/console",
        "mcp:serve",
        "--transport=stdio"
      ]
    }
  }
}
```

## Étape 3 : Vérifier la configuration

### Test manuel

Avant de configurer Claude Desktop, testez que le serveur fonctionne :

```bash
# Test simple
echo '{"jsonrpc":"2.0","method":"initialize","params":{"protocolVersion":"2024-11-05","capabilities":{},"clientInfo":{"name":"test","version":"1.0.0"}},"id":1}' | php /chemin/vers/thelia/bin/console mcp:serve

# Avec DDEV
cd /Applications/Sites/Thelia2.6
echo '{"jsonrpc":"2.0","method":"initialize","params":{"protocolVersion":"2024-11-05","capabilities":{},"clientInfo":{"name":"test","version":"1.0.0"}},"id":1}' | ddev exec php bin/console mcp:serve
```

**Réponse attendue :**
```json
{"jsonrpc":"2.0","result":{"protocolVersion":"2024-11-05","capabilities":{"tools":{"listChanged":true},"resources":{"subscribe":false,"listChanged":true}},"serverInfo":{"name":"thelia-mcp","version":"1.0.0"}},"id":1}
```

### Vérifier dans Claude Desktop

1. Redémarrez Claude Desktop après avoir modifié la configuration
2. Ouvrez une nouvelle conversation
3. Cliquez sur l'icône MCP (🔌) dans la barre d'outils
4. Vérifiez que "thelia" apparaît dans la liste des serveurs connectés

## Étape 4 : Première utilisation

Une fois connecté, essayez ces commandes :

### Tester la connexion

> "Liste les tools MCP Thelia disponibles"

### Explorer le catalogue

> "Montre-moi les catégories de la boutique"

> "Recherche les produits contenant 'shirt'"

### Consulter les stats

> "Quelles sont les ventes d'aujourd'hui ?"

> "Combien de commandes sont en attente ?"

## Configuration avancée

### Mode debug

Pour voir les messages MCP dans les logs :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": [
        "/chemin/vers/thelia/bin/console",
        "mcp:serve",
        "--transport=stdio",
        "--debug"
      ]
    }
  }
}
```

Les logs de debug seront écrits sur stderr.

### Variables d'environnement

Vous pouvez passer des variables d'environnement :

```json
{
  "mcpServers": {
    "thelia": {
      "command": "php",
      "args": [
        "/chemin/vers/thelia/bin/console",
        "mcp:serve"
      ],
      "env": {
        "THELIA_ENV": "prod",
        "APP_DEBUG": "0"
      }
    }
  }
}
```

### Plusieurs boutiques

Si vous gérez plusieurs boutiques Thelia :

```json
{
  "mcpServers": {
    "boutique-principale": {
      "command": "php",
      "args": ["/var/www/boutique1/bin/console", "mcp:serve"]
    },
    "boutique-test": {
      "command": "php",
      "args": ["/var/www/boutique2/bin/console", "mcp:serve"]
    }
  }
}
```

## Dépannage

### Le serveur n'apparaît pas dans Claude Desktop

1. **Vérifiez le chemin PHP** :
   ```bash
   which php  # macOS/Linux
   where php  # Windows
   ```

2. **Vérifiez le chemin Thelia** :
   ```bash
   ls -la /chemin/vers/thelia/bin/console
   ```

3. **Testez manuellement** :
   ```bash
   php /chemin/vers/thelia/bin/console mcp:serve --help
   ```

4. **Vérifiez les logs Claude Desktop** :
   - macOS : `~/Library/Logs/Claude/`
   - Windows : `%APPDATA%\Claude\logs\`

### Erreur "Module not found"

Le module TheliaMcp n'est pas activé :

```bash
php bin/console module:activate TheliaMcp
php bin/console cache:clear
```

### Erreur de connexion à la base de données

Vérifiez que la base de données est accessible :

```bash
php bin/console thelia:dev:db:diff
```

Si vous utilisez DDEV, assurez-vous que les conteneurs sont démarrés :

```bash
ddev start
```

### Timeout lors des requêtes

Augmentez le timeout PHP ou optimisez les requêtes :

```bash
# Dans php.ini ou en ligne de commande
php -d max_execution_time=60 bin/console mcp:serve
```

### Erreur JSON parsing

Les messages MCP doivent être du JSON valide sur une seule ligne. Vérifiez que :
- Pas de sortie avant le JSON (warnings PHP, notices)
- Mode production activé pour éviter les messages de debug

```bash
php bin/console mcp:serve 2>/dev/null  # Redirige stderr
```

## Sécurité

### Mode stdio (local)

En mode stdio, le serveur est exécuté avec les permissions de votre utilisateur local. C'est sécurisé car :
- Pas d'accès réseau
- Authentification implicite (vous êtes déjà connecté à votre machine)
- Le serveur s'arrête quand Claude Desktop ferme la connexion

### Bonnes pratiques

1. **N'exposez jamais le mode stdio sur le réseau**
2. **Utilisez un utilisateur avec permissions limitées** si possible
3. **Gardez Thelia à jour** pour les correctifs de sécurité
4. **Surveillez les logs** pour détecter les utilisations anormales

## Ressources supplémentaires

- [Documentation MCP](https://modelcontextprotocol.io/)
- [Documentation Thelia](https://doc.thelia.net/)
- [Claude Desktop](https://claude.ai/download)
