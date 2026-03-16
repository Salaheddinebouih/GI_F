# 🚀 Guide de Test des Optimisations de Performance

**Date**: 16 Mars 2026  
**Objectif**: Valider que les optimisations réduisent le temps de réponse

---

## 📊 Tests à Effectuer

### **Test 1: Temps de Réponse Brut (cURL)**

```bash
# Test API menu - 1er appel (cache MISS)
time curl http://localhost:8000/api/v1/menu

# Résultat attendu AVANT optimisations: ~150-300ms
# Résultat attendu APRÈS optimisations: ~5-50ms (selon Redis)
```

```bash
# Test API menu - 2ème appel (cache HIT)
time curl http://localhost:8000/api/v1/menu

# Résultat attendu: ~2-5ms (une fois en cache)
```

**Répéter pour :️**
```bash
time curl http://localhost:8000/api/v1/projects/mon-projet
time curl http://localhost:8000/api/v1/articles/mon-article
```

---

### **Test 2: Utiliser Apache Bench (ab)**

Tu dois avoir Apache Tools installé. Sinon :
```bash
# Windows: installer Apache bench
# Ou utiliser: https://httpd.apache.org/docs/2.4/programs/ab.html
```

```bash
# Test de charge: 100 requêtes avec concurrence de 10
ab -n 100 -c 10 http://localhost:8000/api/v1/menu

# Résultats clés:
# Requests per second: [#.##] (plus élevé = mieux)
# Time per request: [#.##]ms (plus bas = mieux)
```

**Exemple de sortie :**
```
Benchmarking localhost (be patient)...
Completed 100 requests
Completed 200 requests
Finished 500 requests

Server Software:        (Laravel/PHP)
Server Hostname:        localhost
Server Port:            8000

Requests per second:    150.25 [#/sec] ✅ (RAPIDE!)
Time per request:       6.65 [ms] ✅  (< 10ms = TRÈS BON)
Time per connect:       1.23 [ms]
```

---

### **Test 3: Google Lighthouse (Chrome)**

**Étapes:**
1. Ouvre `http://localhost:8000` dans Chrome
2. Appuie sur `F12` (DevTools)
3. Allez à l'onglet **"Lighthouse"**
4. Cliquez **"Analyze page load"**
5. Regardez le score "Performance"

**Résultats attendus:**
- Score Performance: > 80 (avant: < 50)
- First Contentful Paint (FCP): < 1.8s
- Largest Contentful Paint (LCP): < 2.5s
- Speed Index: < 3.4s

---

### **Test 4: Laravel Debugbar (Quantité de queries)**

**Installation:**
```bash
composer require barryvdh/laravel-debugbar --dev
```

**Usage:**
1. Allez à `http://localhost:8000/api/v1/menu`
2. Regardez la barre en bas de la page
3. Cliquez sur "Queries"

**Résultats attendus:**
```
AVANT optimisations:
  ├── 1 query: SELECT * FROM pages WHERE category = 'header_hero'
  └── Temps: 150ms

APRÈS optimisations:
  ├── 0 queries (tout en cache Redis)
  └── Temps: 2-5ms ✅
```

---

### **Test 5: Le vrai test - Vérifier le Cache**

**Dossier du cache (si tu utilises File Cache):**
```bash
# Regarde où le cache est stocké
ls -la storage/framework/cache/

# Vérifie que les fichiers cache sont créés
# Les noms seront quelque chose comme:
# - salah_menu:header_hero
# - salah_project:mon-projet
# - salah_article:mon-article
```

**Avec Redis (meilleur):**
```bash
# Connect to Redis CLI
redis-cli

# Voir toutes les clés cachées
KEYS salah_*

# Résultat attendu:
# 1) "salah_menu:header_hero"
# 2) "salah_project:mon-projet"
# 3) "salah_article:mon-article"
# ...

# Voir combien de temps il reste pour une clé
TTL salah_menu:header_hero
# Résultat: 86145 (secondes restantes = ~24h)

# Voir la valeur du cache
GET salah_menu:header_hero
# Affiche les données JSON en cache

# Invalider manuellement un cache
DEL salah_menu:header_hero
```

---

## 🧪 Scénario Complet de Test

### **Avant les optimisations**

```bash
# Terminal 1: Démarre le serveur Laravel
php artisan serve

# Terminal 2: Teste la vitesse
time curl http://localhost:8000/api/v1/menu
# real: 0m0.156s ❌ (LENT)

time curl http://localhost:8000/api/v1/menu
# real: 0m0.142s ❌ (À CHAQUE FOIS LENT - pas de cache)
```

### **Après les optimisations**

```bash
# Terminal 1: Démarre le serveur Laravel
php artisan serve

# Terminal 2: Configure Redis (ou File cache)
# Édite .env et ajoute:
# CACHE_STORE=redis

# Terminal 3: Teste la vitesse
time curl http://localhost:8000/api/v1/menu
# real: 0m0.034s ✅ (RAPIDE - 1er appel, crée le cache)

time curl http://localhost:8000/api/v1/menu
# real: 0m0.005s ✅ (TRÈS RAPIDE - de Redis!)

time curl http://localhost:8000/api/v1/menu
# real: 0m0.004s ✅ (ULTRA RAPIDE)
```

---

## 📈 Comparaison Avant/Après

| Métrique | Avant | Après | Amélioration |
|----------|-------|-------|-------------|
| **Temps 1er appel** | ~150ms | ~30-50ms | 3-5x |
| **Temps 2ème appel** | ~150ms | ~2-5ms | **30-75x** ✅ |
| **Requêtes DB par appel** | 1 | 0 (cache) | 100% ↓ |
| **Charge CPU** | Élevée | Très basse | 80% ↓ |
| **Charge DB** | Importante | Minime | 95% ↓ |

---

## 🔧 Troubleshooting

### **Redis ne fonctionne pas ?**

```bash
# Vérifie que Redis est installé
redis-cli ping
# Résultat: PONG ✅

# Si erreur "Could not connect to Redis at..."
# Alors revenir à File cache en .env:
# CACHE_STORE=file
```

### **Le cache n'est pas actualisé ?**

```bash
# Vider tout le cache manuellement
php artisan cache:clear

# Ou en Tinker
php artisan tinker
>>> Cache::clear()
```

### **Vérifier que les observers fonctionnent**

```php
// Ouvre Tinker
php artisan tinker

// Crée un project (trigger observer)
>>> $p = new \App\Models\Project(['title' => 'Test', 'slug' => 'test']);
>>> $p->save();

// Vérifier que le cache a été créé
>>> Cache::get('project:test')
```

---

## 📊 Graphique de Performance

```
Temps de réponse (ms)
│
150 │ ███ AVANT (Database)
    │ ███
100 │ ███
    │ ███
 50 │ ███     ██ APRÈS (Cache Redis - 1er appel)
    │ ███     ██
  0 │ ███ ██   █ APRÈS (Cache Redis - appels suivants) ✅
    └────────────────────────────
      Appel 1  Appel 2  Appel 3
```

---

## ✅ Checklist de Validation

- [ ] Installer Redis (ou utiliser File cache)
- [ ] Configurer `.env` avec `CACHE_STORE=redis`
- [ ] Tester avec `time curl` - temps < 10ms
- [ ] Tester avec `ab` - > 100 req/sec
- [ ] Vérifier Google Lighthouse Score > 80
- [ ] Vérifier Debugbar - 0 queries en cache
- [ ] Vérifier Redis - clés visibles avec `KEYS salah_*`
- [ ] Tester invalidation - éditer une page en Filament, cache cleared
- [ ] Tester en production - déployer et mesurer

---

## 📞 Notes

- **Cache TTL** : 24 heures (86400 secondes)
- **Cache Keys** : `salah_menu:header_hero`, `salah_project:slug`, etc.
- **Observers** : Invalident automatiquement le cache quand contenu change
- **Redis** : Très recommandé pour production (50-100x plus rapide)
- **File Cache** : OK pour développement/faible traffic

---

**Generé le**: 16 Mars 2026 ⚡
