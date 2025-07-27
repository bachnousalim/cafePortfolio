# 🔧 Guide de Dépannage - Images de Menu

## 🚨 Problèmes Courants et Solutions

### 1. Image ne s'affiche pas dans le template

**Symptômes :**
- Icône d'image cassée dans le template
- Image manquante dans l'affichage du menu

**Diagnostic :**
```bash
# Vérifier la structure des dossiers
php artisan images:diagnose

# Vérifier un café spécifique
php artisan images:diagnose {cafe_id}
```

**Solutions possibles :**

#### A. Café non publié
```php
// Publier le café
$cafe = Cafe::find($cafeId);
$cafe->update(['is_published' => true]);
```

#### B. Template non assigné
```php
// Assigner un template par défaut
$cafe = Cafe::find($cafeId);
$template = Template::where('name', 'modern')->first();
$cafe->templates()->attach($template->id, ['is_active' => true]);
```

#### C. Image non stockée correctement
```php
// Vérifier si l'image existe
$menuItem = MenuItem::find($itemId);
if ($menuItem->hasImage('image')) {
    echo "Image URL: " . $menuItem->getImageUrl('image');
} else {
    echo "Aucune image trouvée";
}
```

### 2. Erreur d'upload d'image

**Symptômes :**
- Erreur lors de l'upload
- Image non sauvegardée

**Solutions :**

#### A. Vérifier les permissions
```bash
# Vérifier les permissions du dossier storage
chmod -R 755 storage/app/public
```

#### B. Vérifier le lien symbolique
```bash
# Recréer le lien symbolique
php artisan storage:link
```

#### C. Vérifier la configuration
```php
// Vérifier la configuration du disque public
Storage::disk('public')->exists('test.txt');
```

### 3. Images stockées mais non trouvées

**Diagnostic :**
```bash
# Vérifier la structure des fichiers
ls -la storage/app/public/cafes/{cafe_id}/menu/
```

**Solutions :**

#### A. Dossiers manquants
```php
// Créer les dossiers manquants
Storage::disk('public')->makeDirectory("cafes/{$cafeId}/menu");
```

#### B. Problème de cache
```bash
# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### 4. URL incorrecte

**Symptômes :**
- Images avec URL localhost au lieu de l'URL de production

**Solutions :**

#### A. Vérifier la configuration APP_URL
```env
# Dans le fichier .env
APP_URL=http://votre-domaine.com
```

#### B. Utiliser des URLs relatives
```php
// Dans les templates, utiliser asset() au lieu de url()
<img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}">
```

## 🛠️ Commandes Utiles

### Diagnostic
```bash
# Diagnostic complet
php artisan images:diagnose

# Diagnostic d'un café spécifique
php artisan images:diagnose {cafe_id}

# Vérifier les éléments de menu
php artisan tinker
>>> App\Models\MenuItem::with('menuCategory.cafe')->get()->each(function($item) { echo "Item: {$item->name} - Image: " . ($item->image ?? 'Aucune') . "\n"; });
```

### Correction
```bash
# Publier un café
php artisan tinker
>>> App\Models\Cafe::find({cafe_id})->update(['is_published' => true]);

# Assigner un template
php artisan tinker
>>> $cafe = App\Models\Cafe::find({cafe_id});
>>> $template = App\Models\Template::where('name', 'modern')->first();
>>> $cafe->templates()->attach($template->id, ['is_active' => true]);

# Nettoyer les images orphelines
php artisan tinker
>>> $imageService = app(App\Services\ImageService::class);
>>> $imageService->cleanupOrphanedImages({cafe_id});
```

## 📋 Checklist de Vérification

### Avant de signaler un problème :

- [ ] Le café est-il publié ? (`is_published = true`)
- [ ] Un template est-il assigné au café ?
- [ ] L'image existe-t-elle dans le stockage ?
- [ ] Le lien symbolique est-il créé ?
- [ ] Les permissions sont-elles correctes ?
- [ ] L'URL de base est-elle configurée ?

### Vérification rapide :

```php
// Script de vérification rapide
$cafe = Cafe::find($cafeId);
echo "Publié: " . ($cafe->is_published ? 'Oui' : 'Non') . "\n";
echo "Template: " . ($cafe->activeTemplate()->name ?? 'Aucun') . "\n";

$menuItem = MenuItem::find($itemId);
echo "Image: " . ($menuItem->image ?? 'Aucune') . "\n";
echo "Image existe: " . ($menuItem->hasImage('image') ? 'Oui' : 'Non') . "\n";
```

## 🔍 Logs et Debug

### Activer le debug
```php
// Dans AppServiceProvider.php
if (app()->environment('local')) {
    \DB::listen(function($query) {
        \Log::info($query->sql, $query->bindings);
    });
}
```

### Vérifier les logs
```bash
# Voir les logs d'erreur
tail -f storage/logs/laravel.log

# Voir les logs d'upload
grep "upload" storage/logs/laravel.log
```

## 📞 Support

Si le problème persiste après avoir suivi ce guide :

1. Collectez les informations de diagnostic
2. Vérifiez les logs d'erreur
3. Testez avec un café et un élément de menu de test
4. Documentez les étapes de reproduction

---

**Note :** Ce guide couvre les problèmes les plus courants. Pour des problèmes spécifiques, consultez la documentation complète du système d'images. 