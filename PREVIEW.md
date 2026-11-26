# Prévisualisation locale N.x.x

Le socle N.x.x est séparé du site XAMPP historique. Pour le prévisualiser avec les routes FR, EN et PT :

```powershell
.\scripts\start-preview.ps1
```

Le site est alors disponible sur `http://127.0.0.1:3021/fr/`. Le routeur `preview-router.php` ne sert qu'au serveur PHP intégré ; Apache/XAMPP continue d'utiliser les fichiers `.htaccess` existants.
