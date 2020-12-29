# Ameise

```bash
composer require supersonic/ameise-laravel-socialite-provider
```

## Installation & Basic Usage

Please see the [Base Installation Guide](https://socialiteproviders.com/usage/), then follow the provider specific instructions below.

### Add configuration to `config/services.php`

```php
'ameise' => [    
  'client_id' => env('AMEISE_CLIENT_ID'),  
  'client_secret' => env('AMEISE_CLIENT_SECRET'),  
  'redirect' => env('AMEISE_REDIRECT_URI'),  
  'base_url' => env('AMEISE_BASE_URL'),  
],
```

### Add provider event listener

Configure the package's listener to listen for `SocialiteWasCalled` events.

Add the event to your `listen[]` array in `app/Providers/EventServiceProvider`. See the [Base Installation Guide](https://socialiteproviders.com/usage/) for detailed instructions.

```php
protected $listen = [
    \SocialiteProviders\Manager\SocialiteWasCalled::class => [
        // ... other providers
        'Supersonic\\AmeiseLaravelSocialiteProvider\\AmeiseExtendSocialite@handle',
    ],
];
```

### Usage

You should now be able to use the provider like you would regularly use Socialite (assuming you have the facade installed):

```php
return Socialite::driver('ameise')->redirect();
```

### Returned User fields

- ``mandant_id``
- ``vermittler_id``
- ``mitarbeiter_id``
