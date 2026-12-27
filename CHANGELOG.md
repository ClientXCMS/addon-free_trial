# Journal des modifications

Toutes les modifications notables de l'extension Free trial sont consignées ici.

Le format suit [Keep a Changelog](https://keepachangelog.com/fr/1.1.0/) et le projet adhère au [versionnage sémantique](https://semver.org/lang/fr/).

## [1.4.2] - 2026-12-24

### Ajouté

- Commande `free_trial:recount`, qui recompte les essais en cours de chaque configuration.
- Permission « Gérer les essais gratuits », demandée par toutes les pages d'administration de l'extension et par sa carte dans les paramètres.

### Corrigé

- Un service en essai propose les moyens de paiement qui acceptent sa monnaie, avec ClientXCMS 2.18 ou plus récent.
- Un essai avec option se commande à toutes les périodicités du produit, et le service garde la périodicité choisie. Un produit à paiement unique garde un essai qui se termine à sa date.
- Une commande d'essai est enregistrée en entier, facture, lignes et compteurs, ou pas du tout.
- Un essai commandé pendant la suppression de sa configuration est refusé avec un message, ou annulé avec elle.
- Le nombre maximum d'essais en cours est respecté quand plusieurs clients commandent en même temps, et reste appliqué quand vous l'abaissez sous le nombre d'essais en cours.
- Le nombre d'essais maximum par client compte aussi les essais commandés qui attendent leur livraison.
- Un essai qui se termine quitte une seule fois le nombre d'essais en cours, qu'il soit résilié, expiré, renouvelé ou changé d'offre.
- Un essai annulé ou remboursé avant sa livraison quitte le nombre d'essais en cours.
- Le nombre d'essais en cours est recompté à chaque commande, annulation ou fin d'essai : il suit vos commandes et vos services.
- Une ligne d'essai dont la configuration n'existe plus dit pourquoi elle ne peut pas être livrée, et sa facture reste consultable.
- Les pages d'administration de l'extension suivent le préfixe d'administration réglé.

### Après la mise à jour

- Lancez `php artisan free_trial:recount` : la commande compare le nombre d'essais en cours de chaque configuration avec vos commandes et vos services, sans rien modifier. Si un nombre diffère, relancez-la avec `--apply` pour le corriger tout de suite, sans attendre le prochain essai commandé ou terminé.
- Donnez la permission « Gérer les essais gratuits » aux rôles non administrateurs qui gèrent les essais : sans elle, ils n'ont plus accès à ces pages. Un rôle administrateur n'a rien à faire.
- Si votre préfixe d'administration n'est pas `admin`, les pages de l'extension changent d'adresse pour le suivre : mettez à jour vos favoris.

## [1.4.1] - 2026-12-23

### Corrigé

- Supprimer une configuration d'essai n'annule que ses lignes d'essai en attente de livraison. Les lignes des autres produits et des autres configurations gardent leur état, et une ligne d'essai déjà livrée, annulée ou remboursée garde ses dates. Jusqu'ici, la suppression annulait aussi des lignes de facture sans rapport avec la configuration.
- Les lignes annulées par une suppression faite avant cette version ne sont pas rétablies par la mise à jour. Toutes celles d'une même suppression portent la même date d'annulation. Si plusieurs suppressions ont eu lieu, une ligne non livrée porte la date de la dernière.
