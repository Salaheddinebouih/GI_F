# API Documentation - GiEnergy Back-office

## Base URL
```
http://localhost:8000/api
```

## Endpoints disponibles

### 1. Récupérer toutes les pages
```
GET /api/pages
```
**Réponse :**
```json
{
  "success": true,
  "data": [...]
}
```

### 2. Récupérer une page par catégorie
```
GET /api/pages/category/{category}
```
**Exemple :** `/api/pages/category/home`

### 3. Endpoints spécifiques par page

#### Header & Hero
```
GET /api/pages/header-hero
```

#### Page d'accueil
```
GET /api/pages/home
```

#### Qui sommes-nous
```
GET /api/pages/about
```

#### Nos solutions
```
GET /api/pages/solutions
```

#### Nos projets
```
GET /api/pages/projects
```

#### Actualités
```
GET /api/pages/news
```

#### Contact
```
GET /api/pages/contact
```

#### Footer
```
GET /api/pages/footer
```

### 4. Pages personnalisées
```
GET /api/pages/custom
```
Récupère toutes les pages personnalisées créées via le back-office.

### 5. Page complète (avec header et footer)
```
GET /api/pages/full?page=home
```
**Paramètres :**
- `page` : catégorie de la page (home, about, solutions, etc.)

**Réponse :**
```json
{
  "success": true,
  "data": {
    "header_hero": {...},
    "content": {...},
    "footer": {...}
  }
}
```

## Utilisation dans React

### Exemple de fetch
```javascript
// Récupérer la page d'accueil
fetch('http://localhost:8000/api/pages/home')
  .then(response => response.json())
  .then(data => {
    console.log(data.data.settings);
  });
```

### Exemple avec axios
```javascript
import axios from 'axios';

// Configuration de base
const api = axios.create({
  baseURL: 'http://localhost:8000/api',
});

// Récupérer toutes les pages
const getAllPages = async () => {
  const response = await api.get('/pages');
  return response.data.data;
};

// Récupérer une page spécifique
const getHomePage = async () => {
  const response = await api.get('/pages/home');
  return response.data.data;
};

// Récupérer page complète avec header et footer
const getFullPage = async (pageCategory) => {
  const response = await api.get(`/pages/full?page=${pageCategory}`);
  return response.data.data;
};
```

## Structure des données

Chaque page retourne un objet avec :
- `id` : ID de la page
- `category` : Catégorie/identifiant de la page
- `settings` : Objet JSON contenant toutes les données de la page
- `created_at` : Date de création
- `updated_at` : Date de dernière modification

### Exemple de réponse
```json
{
  "success": true,
  "data": {
    "id": 1,
    "category": "home",
    "settings": {
      "home_slides": [...],
      "home_expertise_subtitle": "NOS EXPERTISES",
      "home_expertise_title": "Solutions Complètes",
      ...
    },
    "created_at": "2026-02-23T12:00:00.000000Z",
    "updated_at": "2026-02-23T12:00:00.000000Z"
  }
}
```

## CORS Configuration

L'API accepte les requêtes depuis :
- `http://localhost:3000`
- `http://localhost:5173`
- `http://127.0.0.1:3000`
- `http://127.0.0.1:5173`

Si votre front-end React tourne sur un autre port, ajoutez-le dans `config/cors.php`.
