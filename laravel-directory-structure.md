# Laravel Directory Structure and Key Files

## Root Directory

```
app/                    # Application core code
bootstrap/              # Application bootstrapping
config/                 # Configuration files
database/               # Database migrations, seeds, factories
public/                 # Publicly accessible files (entry point)
resources/              # Views, assets, language files
routes/                 # Route definitions
storage/                # Compiled files, logs, cache, file uploads
tests/                  # Automated tests
vendor/                 # Composer dependencies
.env                    # Environment configuration
.env.example            # Example environment file
artisan                 # Laravel CLI tool
composer.json           # Composer dependencies
composer.lock           # Composer lock file
package.json            # NPM dependencies (if using Laravel Mix)
phpunit.xml             # PHPUnit configuration
server.php              # Laravel development server
webpack.mix.js          # Laravel Mix configuration
```

## App Directory

The `app` directory contains the core code of your application.

```
app/
├── Console/            # Custom Artisan commands
├── Exceptions/         # Custom exception handlers
├── Http/
│   ├── Controllers/    # Controllers
│   ├── Middleware/     # Middleware
│   └── Kernel.php      # HTTP kernel (middleware registration)
├── Models/             # Eloquent models
├── Providers/          # Service providers
├── View/               # Custom Blade components
├── Policies/           # Authorization policies
├── Notifications/      # Notification classes
├── Jobs/               # Queueable jobs
├── Events/             # Event classes
├── Listeners/          # Event listeners
├── Mail/               # Mailable classes
├── Rules/              # Custom validation rules
└── helpers.php         # Custom helper functions
```

## Bootstrap Directory

```
bootstrap/
├── app.php             # Application bootstrap process
└── cache/              # Bootstrapping files cache
    ├── config.php      # Cached configuration
    ├── packages.php    # Cached packages info
    └── services.php    # Cached services info
```

## Config Directory

Contains all configuration files for the application.

```
config/
├── app.php             # Application configuration
├── auth.php            # Authentication configuration
├── broadcasting.php    # Broadcasting configuration
├── cache.php           # Cache configuration
├── cors.php            # CORS configuration
├── database.php        # Database configuration
├── filesystems.php     # Filesystem configuration
├── hashing.php         # Hashing configuration
├── logging.php         # Logging configuration
├── mail.php            # Mail configuration
├── queue.php           # Queue configuration
├── services.php        # Third-party services configuration
├── session.php         # Session configuration
└── view.php            # View configuration
```

## Database Directory

Contains database-related files.

```
database/
├── factories/          # Model factories
├── migrations/         # Database migrations
├── seeders/            # Database seeders
└── schema/             # Database schema (rarely used)
```

## Public Directory

The only directory that should be publicly accessible.

```
public/
├── index.php           # Entry point for all requests
├── favicon.ico         # Favicon
├── robots.txt          # Robots file
└── .htaccess           # Apache configuration
```

## Resources Directory

Contains views, raw assets, and localization files.

```
resources/
├── js/                 # JavaScript files
├── sass/               # Sass files
├── css/                # CSS files
├── views/              # Blade templates
│   ├── components/     # Blade components
│   ├── layouts/        # Layout templates
│   └── vendor/         # Package views
└── lang/               # Language files
```

## Routes Directory

Contains all route definitions.

```
routes/
├── api.php             # API routes
├── web.php             # Web routes
├── console.php         # Console routes
└── channels.php        # Broadcasting channels
```

## Storage Directory

Contains compiled files, logs, and uploaded files.

```
storage/
├── app/                # Application files
│   └── public/         # Publicly accessible files
├── framework/          # Framework generated files
│   ├── cache/          # Cache files
│   ├── sessions/       # Session files
│   ├── testing/        # Testing files
│   └── views/          # Compiled views
└── logs/               # Log files
```

## Tests Directory

Contains automated tests.

```
tests/
├── Feature/            # Feature tests
├── Unit/               # Unit tests
├── CreatesApplication.php
├── TestCase.php
└── Pest.php            # Pest configuration (if using Pest)
```

## Key Files Explained

### 1. app/Http/Kernel.php
Controls the HTTP kernel which handles middleware registration and route middleware.

```php
protected $middleware = [
    // Global HTTP middleware
];

protected $middlewareGroups = [
    'web' => [
        // Web middleware group
    ],
    'api' => [
        // API middleware group
    ],
];

protected $routeMiddleware = [
    // Route middleware aliases
];
```

### 2. app/Providers/AppServiceProvider.php
Main service provider where you can register bindings, singletons, and perform application setup.

```php
public function register()
{
    // Register services
}

public function boot()
{
    // Perform actions after all services are registered
}
```

### 3. .env
Environment configuration file that should not be committed to version control.

```env
APP_NAME=Laravel
APP_ENV=local
APP_KEY=
APP_DEBUG=true
APP_URL=http://localhost

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### 4. config/app.php
Main application configuration file.

```php
'name' => env('APP_NAME', 'Laravel'),
'env' => env('APP_ENV', 'production'),
'debug' => (bool) env('APP_DEBUG', false),
'url' => env('APP_URL', 'http://localhost'),
'timezone' => 'UTC',
'locale' => 'en',
'key' => env('APP_KEY'),
'cipher' => 'AES-256-CBC',
```

### 5. public/index.php
Entry point for all requests to the application.

```php
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);
$response->send();
$kernel->terminate($request, $response);
```

### 6. artisan
Laravel's command-line interface tool.

```bash
php artisan serve
php artisan make:model Post -mf
php artisan migrate
```

### 7. composer.json
Defines project dependencies.

```json
{
    "require": {
        "php": "^8.0",
        "laravel/framework": "^9.0"
    },
    "require-dev": {
        "phpunit/phpunit": "^9.0"
    }
}
```

### 8. routes/web.php
Defines web routes for the application.

```php
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('posts', PostController::class);
```

### 9. routes/api.php
Defines API routes for the application.

```php
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    
    Route::apiResource('posts', PostController::class);
});
```

### 10. config/database.php
Database configuration.

```php
'connections' => [
    'mysql' => [
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'database' => env('DB_DATABASE', 'forge'),
        'username' => env('DB_USERNAME', 'forge'),
        'password' => env('DB_PASSWORD', ''),
    ],
],
```

Understanding this directory structure and key files is essential for working effectively with Laravel applications. Each directory and file has a specific purpose that contributes to the framework's organization and functionality.