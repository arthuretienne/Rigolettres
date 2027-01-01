# Rigolettres · WordPress et WooCommerce

Lire le journal et les cases pertinentes de audit.md avant de traiter une fonctionnalité. Consulter CLAUDE.md pour le contexte, design-system.md et blocksy-child/README.md pour le rendu. À livraison, actualiser la case et le journal avec la date et les contrôles effectués.

- Le thème enfant blocksy-child/ est la source déployée. functions.php charge automatiquement includes/*.php. Séparer les modules par fonction et éviter de dupliquer les hooks dans les snippets. Utiliser les gabarits de template-parts/ et les variables --rigo-* de style.css. Garder les styles d'accueil dans assets/css/home.css.
- Échapper les sorties selon le contexte WordPress et préserver les hooks WooCommerce. Pour un parcours modifié, vérifier sur une instance de test les vues mobile et bureau, le clavier et le panier sans paiement réel. Signaler les vues non vérifiées.
- Depuis la racine, lancer `php tests/theme-smoke.php`. Linter chaque fichier PHP du thème avec `php -l`. En PowerShell, utiliser `Get-ChildItem blocksy-child -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName; if ($LASTEXITCODE) { throw $_.FullName } }`.
- Un push sur main touchant blocksy-child/ déclenche le déploiement. Garder tests et outillage hors du thème. Ne pas intervenir sur l'hébergement ou les commandes réelles pour tester.

## Livraison

- Vérifier la branche et les modifications locales avant d'éditer. Isoler les tâches parallèles dans des worktrees distincts. Un nouveau worktree ne contient pas les changements non commités.
- Pour une correction, reproduire le défaut sur un exemple minimal et ajouter un test de régression si possible. Vérifier le diff final et préciser les contrôles exécutés, les échecs et les limites.
- Pour une modification importante destinée à une PR, demander une seconde lecture indépendante si la délégation est disponible et autorisée. Fournir l'objectif et le diff exact. Vérifier les constats avant de corriger. Distinguer une relecture personnelle d'une revue indépendante.
