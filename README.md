# abz-test

Important:
Make sure to add "SUBORDINATES=15" to your .env file in case you want to have over 50000 employees. Make sure to add this to your env file BEFORE seeding the database.

Database of choice is PostgreSQL. TO check employee levels, I recommend using PGAdmin4.

SUBORDINATES determines how many subordinates each employee higher than level 1 has.

Hierarchy is cascading, so the CEO will have 15 subordinates. Each of those subordinates will have 15 subordinates themselves until level 1 employees are reached, who do not have subordinates.

If there is only one employee of a certain level (for example a CEO) and the user tries to delete them, the delete will fail. That is not a bug. It is a measure to preserve hierarchy.

In order to run the application, make sure to run these commands.

```
composer install
```
```
npm install
```
```
php artisan key:generate
```
```
php artisan migrate
```
```
php artisan migrate:refresh --seed
```

To run the application:

```
npm run dev
```

```
php artisan serve
```

Used plugins:

- intervention/image
- intervention/image-laravel
- jeroennoten/laravel-adminlte
- kartik-v/bootstrap-fileinput
- laravel/framework
- laravel/tinker
- power-components/livewire-powergrid
- snapappointments/bootstrap-select

Standard login credentials are:

email: ```test@example.com```
password: ```password```
