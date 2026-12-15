# le-panier-du-coin
Site de vente local


## Nouvelles commandes:

``` bash
php artisan serve -> run le docker et accéder à localhost:8080
php artisan db:seed  -> ./vendor/bin/sail artisan db:seed


# 1. réparer le lanceur Sail vide
cp vendor/laravel/sail/bin/sail vendor/bin/sail && chmod +x vendor/bin/sail

# 2. démarrer Docker (équivalent de "artisan serve" ici)
./vendor/bin/sail up -d

# Puis ouvrir http://localhost:8080 (à cause de APP_PORT=8080 dans .env).
# Ensuite, pour la base :
./vendor/bin/sail artisan migrate --seed

```

