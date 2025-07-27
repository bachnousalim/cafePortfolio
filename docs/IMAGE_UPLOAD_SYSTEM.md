# 📸 Système d'Upload d'Images

## 🎯 Vue d'ensemble

Le système d'upload d'images permet de gérer efficacement le stockage et l'organisation des images dans l'application Cafe Portfolio. Chaque image est stockée dans un dossier organisé par café et par type.

## 📁 Structure des Dossiers

```
storage/app/public/
└── cafes/
    └── {cafe_id}/
        ├── logos/          # Logos des cafés
        ├── covers/         # Images de couverture
        ├── menu/           # Images des plats
        ├── gallery/        # Images de galerie
        └── misc/           # Autres images
```

## 🔧 Configuration

### 1. Lien Symbolique
Le lien symbolique a été créé pour accéder aux fichiers publics :
```bash
php artisan storage:link
```

### 2. Service ImageService
Le service `ImageService` gère toutes les opérations d'upload :

```php
use App\Services\ImageService;

$imageService = app(ImageService::class);

// Upload d'une image
$imagePath = $imageService->uploadImage($file, 'logo', $cafeId, $oldImagePath);

// Suppression d'une image
$imageService->deleteImage($imagePath);

// Récupération de l'URL
$imageUrl = $imageService->getImageUrl($imagePath);
```

### 3. Trait HasImages
Le trait `HasImages` ajoute des méthodes aux modèles :

```php
// Upload d'image
$cafe->uploadImage($file, 'logo', 'logo');

// Suppression d'image
$cafe->deleteImage('logo');

// Récupération de l'URL
$imageUrl = $cafe->getImageUrl('logo');

// Vérification de l'existence
$hasImage = $cafe->hasImage('logo');
```

## 🚀 Utilisation

### 1. Composant Blade
Utilisez le composant `x-image-upload` dans vos vues :

```blade
<x-image-upload 
    type="cafe-logo"
    :model="$cafe"
    field="logo"
    label="Logo du café"
    placeholder="Glissez votre logo ici"
    maxSize="2MB"
    allowedTypes="JPG, PNG, GIF" />
```

### 2. JavaScript
Le fichier `resources/js/image-upload.js` gère :
- Drag & Drop
- Preview en temps réel
- Validation des fichiers
- Upload AJAX
- Notifications

### 3. Routes API
Les routes d'upload sont disponibles :

```php
// Upload de logo
POST /client/cafes/{cafe}/logo

// Upload de couverture
POST /client/cafes/{cafe}/cover

// Upload d'image de menu
POST /client/menu-items/{menuItem}/image

// Upload d'image de galerie
POST /client/gallery-images/{galleryImage}/image

// Suppression d'image
DELETE /client/images

// Information sur l'image
GET /client/images/info

// Nettoyage des images orphelines
POST /client/cafes/{cafe}/cleanup-images
```

## 📋 Fonctionnalités

### ✅ Validation
- Types de fichiers : JPG, PNG, GIF
- Tailles maximales configurables
- Validation côté client et serveur

### ✅ Sécurité
- Authentification requise
- Vérification des permissions
- Noms de fichiers uniques
- Protection CSRF

### ✅ Organisation
- Organisation par café
- Séparation par type d'image
- Noms de fichiers avec timestamp
- Suppression automatique des anciennes images

### ✅ Interface Utilisateur
- Drag & Drop
- Preview en temps réel
- Indicateur de chargement
- Notifications de succès/erreur
- Bouton de suppression

## 🔄 Exemples d'Utilisation

### Upload de Logo de Café
```php
// Dans le contrôleur
public function uploadLogo(Request $request, Cafe $cafe)
{
    $request->validate([
        'logo' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $cafe->uploadImage($request->file('logo'), 'logo', 'logo');
    
    return response()->json([
        'success' => true,
        'message' => 'Logo uploaded successfully'
    ]);
}
```

### Upload d'Image de Menu
```php
// Dans le contrôleur
public function uploadMenuItemImage(Request $request, MenuItem $menuItem)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
    ]);

    $menuItem->uploadImage($request->file('image'), 'menu', 'image');
    
    return response()->json([
        'success' => true,
        'message' => 'Menu item image uploaded successfully'
    ]);
}
```

### Affichage dans les Templates
```blade
@if($cafe->hasImage('logo'))
    <img src="{{ $cafe->getImageUrl('logo') }}" alt="{{ $cafe->name }}" class="logo">
@endif

@if($menuItem->hasImage('image'))
    <img src="{{ $menuItem->getImageUrl('image') }}" alt="{{ $menuItem->name }}" class="menu-image">
@endif
```

## 🛠️ Maintenance

### Nettoyage des Images Orphelines
```php
// Nettoyer les images non référencées
$imageService = app(ImageService::class);
$deletedCount = $imageService->cleanupOrphanedImages($cafeId);
```

### Informations sur les Images
```php
// Obtenir les informations d'une image
$imageInfo = [
    'has_image' => $cafe->hasImage('logo'),
    'image_url' => $cafe->getImageUrl('logo'),
    'image_size' => $cafe->getImageSize('logo'),
    'dimensions' => $cafe->getImageDimensions('logo')
];
```

## 📊 Tailles et Limites

| Type d'Image | Taille Max | Dossier | Description |
|--------------|------------|---------|-------------|
| Logo | 2MB | `logos/` | Logos des cafés |
| Couverture | 5MB | `covers/` | Images de couverture |
| Menu | 2MB | `menu/` | Images des plats |
| Galerie | 5MB | `gallery/` | Images de galerie |

## 🔒 Sécurité

### Permissions
- Seuls les propriétaires des cafés peuvent uploader des images
- Validation des permissions à chaque upload
- Protection contre les accès non autorisés

### Validation
- Types de fichiers strictement contrôlés
- Tailles maximales définies
- Noms de fichiers sécurisés
- Protection CSRF sur toutes les routes

## 🐛 Dépannage

### Problèmes Courants

1. **Lien symbolique manquant**
   ```bash
   php artisan storage:link
   ```

2. **Permissions de dossier**
   ```bash
   chmod -R 755 storage/app/public
   ```

3. **Images non affichées**
   - Vérifier le lien symbolique
   - Vérifier les permissions
   - Vérifier les chemins dans la base de données

4. **Upload échoue**
   - Vérifier la taille du fichier
   - Vérifier le type de fichier
   - Vérifier les permissions du dossier

### Logs
Les erreurs d'upload sont loggées dans :
```
storage/logs/laravel.log
```

## 📈 Performance

### Optimisations
- Images stockées dans le système de fichiers
- URLs publiques pour accès direct
- Suppression automatique des anciennes images
- Validation côté client pour réduire les requêtes

### Monitoring
- Taille des dossiers par café
- Nombre d'images par type
- Espace disque utilisé
- Temps de réponse des uploads

## 🔄 Migration

Si vous avez des images existantes, vous pouvez les migrer vers le nouveau système :

```php
// Exemple de migration d'images existantes
$oldImages = Cafe::whereNotNull('logo')->get();

foreach ($oldImages as $cafe) {
    if (file_exists(public_path($cafe->logo))) {
        $file = new UploadedFile(public_path($cafe->logo), basename($cafe->logo));
        $cafe->uploadImage($file, 'logo', 'logo');
    }
}
```

---

**🎉 Le système d'upload d'images est maintenant prêt à être utilisé !** 