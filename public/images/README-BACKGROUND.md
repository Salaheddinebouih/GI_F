# Image de fond du Backoffice

## Option actuelle
Le backoffice utilise actuellement une image de panneaux solaires depuis Unsplash (gratuit).

## Pour utiliser votre propre image

1. **Placez votre image** dans ce dossier `public/images/`
   - Nom recommandé: `solar-panels-bg.jpg`
   - Format recommandé: JPG ou WebP
   - Résolution recommandée: 1920x1080 ou plus
   - Taille fichier: Optimisez la taille (< 500KB recommandé)

2. **Modifiez le CSS** dans `resources/css/admin-custom.css`
   
   Trouvez cette section (lignes ~24-36):
   ```css
   /* Alternative: Si vous voulez utiliser votre propre image... */
   /* 
   .fi-body {
       background-image: url('/images/solar-panels-bg.jpg');
       background-size: cover;
       background-position: center;
       background-attachment: fixed;
   }
   */
   ```

3. **Décommentez** le code ci-dessus (enlevez les `/*` et `*/`)

4. **Commentez** l'URL Unsplash (ajoutez `/*` et `*/` autour)

5. **Copiez le CSS** mis à jour:
   ```powershell
   Copy-Item "resources\css\admin-custom.css" "public\css\admin-custom.css" -Force
   php artisan view:clear
   ```

6. **Actualisez** le navigateur avec `Ctrl+F5`

## Suggestions d'images
- Panneaux solaires sur toit
- Installation solaire avec ciel bleu
- Centrale solaire en perspective
- Énergie verte/durable
- Utiliser des images avec beaucoup de lumière et de ciel

## Note importante
L'overlay translucide (jaune/ambre) rend l'image plus subtile pour que le texte reste lisible.
Vous pouvez ajuster l'opacité dans le CSS si nécessaire (propriété `rgba(..., 0.XX)`).
