# Simulateur de match de tennis
Simule un match de tennis et calcule le score selon les règles officielles (jeux, sets, tie-break).

## Lancer l'application
1. PHP est requis (le fichier `api.php` doit être exécuté par un serveur).
2. Lancer :  
```bash
php -S localhost:8000
```
3. Ouvrir dans le navigateur : http://localhost:8000/index.html

## Utilisation
1. Renseigner le nom et le niveau (1-10) de chaque joueur
2. Cliquer sur "Générer 150 points aléatoirement"
3. Cliquer sur "Calculer le score" pour voir le résultat, les sets et le détail des jeux

## Règles implémentées
- Un jeu se termine au premier joueur atteignant 4 points avec 2 points d'écart
- Tie-break joué si on a 6-6 
- Un set se termine à 6 jeux avec 2 d'écart, ou 7-6 après tie-break
- Le match est remporté par le premier à gagner 3 sets