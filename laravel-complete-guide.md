# Laravel Complete Learning Guide: From Basic to Intermediate

## Table of Contents
1. [Introduction to Laravel](#introduction-to-laravel)
2. [Environment Setup](#environment-setup)
3. [Laravel Basics](#laravel-basics)
4. [Routing](#routing)
5. [Controllers](#controllers)
6. [Views](#views)
7. [Blade Templates](#blade-templates)
8. [Database & Eloquent ORM](#database--eloquent-orm)
9. [Migrations](#migrations)
10. [Models](#models)
11. [Relationships](#relationships)
12. [Authentication](#authentication)
13. [Middleware](#middleware)
14. [Validation](#validation)
15. [API Resources](#api-resources)
16. [File Storage](#file-storage)
17. [Mail](#mail)
18. [Testing](#testing)
19. [Deployment](#deployment)

---

## Introduction to Laravel

Laravel is a free, open-source PHP web framework created by Taylor Otwell. It follows the MVC (Model-View-Controller) architectural pattern and is designed for the development of web applications following the MVC pattern.

### Key Features:
- Elegant syntax
- MVC architecture
- Built-in authentication
- ORM (Object Relational Mapping)
- Artisan CLI
- Blade templating engine
- Security features
- Testing support

---

## Environment Setup

### Requirements:
- PHP >= 8.0
- Composer - Dependency Manager for PHP
- Database (MySQL, PostgreSQL, SQLite, SQL Server)

### Installation Methods:

#### Method 1: Using Composer (Recommended)
```bash
composer create-project laravel/laravel my-laravel-app
```

#### Method 2: Using Laravel Installer
```bash
composer global require laravel/installer
laravel new my-laravel-app
```

### Directory Structure:
```
app/              # Core application code
bootstrap/        # Application bootstrapping
config/           # Configuration files
database/         # Database migrations, seeds
public/           # Publicly accessible files
resources/        # Views, raw assets
routes/           # Route definitions
storage/          # Compiled files, logs, cache
tests/            # Automated tests
vendor/           # Composer dependencies
.env              # Environment configuration
artisan           # Laravel CLI tool
```

---

## Laravel Basics

### Laravel Application Flow:
1. Request enters through public/index.php
2. Laravel bootstraps the application
3. Request is sent through middleware
4. Routes are matched
5. Controller handles the request
6. Response is returned

### Key Concepts:
- **Service Container**: Manages class dependencies and performs dependency injection
- **Facades**: Provide static-like interface to classes in the service container
- **Contracts**: Set of interfaces that define core Laravel services

### Artisan CLI Commands:
```bash
php artisan list              # List all available commands
php artisan serve             # Start development server
php artisan make:controller   # Create a new controller
php artisan make:model        # Create a new Eloquent model
php artisan make:migration    # Create a new migration
php artisan migrate           # Run database migrations
```

---

## Routing

Routes are defined in the `routes/` directory:
- `routes/web.php` - Web routes (session state, CSRF protection)
- `routes/api.php` - API routes (stateless, prefixed with /api)

### Basic Routes:
```php
// routes/web.php
<?php

use Illuminate\Support\Facades\Route;

// Basic GET route
Route::get('/', function () {
    return 'Hello World';
});

// Route with parameter
Route::get('/user/{id}', function ($id) {
    return 'User '.$id;
});

// Route with optional parameter
Route::get('/user/{id?}', function ($id = null) {
    return $id ? 'User '.$id : 'All users';
});

// Route with regex constraint
Route::get('/user/{id}', function ($id) {
    return 'User '.$id;
})->where('id', '[0-9]+');

// Named routes
Route::get('/user/profile', function () {
    return 'User Profile';
})->name('profile');

// Route redirection
Route::redirect('/here', '/there');

// Route with view
Route::view('/welcome', 'welcome', ['name' => 'Taylor']);
```

### Route Groups:
```php
// Middleware group
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    });
});

// Prefix group
Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        return 'Admin users';
    });
});

// Namespace group
Route::namespace('Admin')->group(function () {
    // Controllers in "App\Http\Controllers\Admin" namespace
    Route::get('/users', [UserController::class, 'index']);
});
```

---

## Controllers

Controllers are stored in `app/Http/Controllers/` directory.

### Creating Controllers:
```bash
php artisan make:controller UserController
php artisan make:controller --resource PostController
```

### Basic Controller:
```php
// app/Http/Controllers/UserController.php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = ['John', 'Jane', 'Bob'];
        return view('users.index', compact('users'));
    }

    public function show($id)
    {
        $user = "User $id";
        return view('users.show', compact('user'));
    }

    public function create()
    {
        return view('users.create');
    }

    public function store(Request $request)
    {
        // Validate and store the user
        $validated = $request->validate([
            'name' => 'required|max:255',
            'email' => 'required|email|unique:users',
        ]);

        // Store user logic here

        return redirect('/users');
    }
}
```

### Resource Controller:
```php
// Routes for resource controller
Route::resource('posts', PostController::class);

// This creates the following routes:
// GET /posts                 index
// GET /posts/create          create
// POST /posts                store
// GET /posts/{post}          show
// GET /posts/{post}/edit     edit
// PUT/PATCH /posts/{post}    update
// DELETE /posts/{post}       destroy
```

---

## Views

Views are stored in `resources/views/` directory and use `.blade.php` extension.

### Basic View:
```php
<!-- resources/views/welcome.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Laravel</title>
</head>
<body>
    <h1>Welcome to Laravel!</h1>
</body>
</html>
```

### Passing Data to Views:
```php
// In controller
return view('users.index', [
    'users' => $users,
    'title' => 'Users List'
]);

// Or using compact
return view('users.index', compact('users', 'title'));
```

### Using Data in Views:
```php
<!-- resources/views/users/index.blade.php -->
<h1>{{ $title }}</h1>
<ul>
    @foreach($users as $user)
        <li>{{ $user }}</li>
    @endforeach
</ul>
```

---

## Blade Templates

Blade is Laravel's templating engine with powerful features.

### Displaying Data:
```php
<!-- Echoing data -->
Hello, {{ $name }}

<!-- Echoing data without escaping -->
Hello, {!! $name !!}

<!-- Checking if variable exists -->
{{ isset($name) ? $name : 'Default' }}
// Or shorter syntax
{{ $name ?? 'Default' }}
```

### Control Structures:
```php
<!-- If statements -->
@if (count($records) === 1)
    I have one record!
@elseif (count($records) > 1)
    I have multiple records!
@else
    I don't have any records!
@endif

<!-- Loops -->
@for ($i = 0; $i < 10; $i++)
    The current value is {{ $i }}
@endfor

@foreach ($users as $user)
    <p>This is user {{ $user->id }}</p>
@endforeach

@forelse ($users as $user)
    <li>{{ $user->name }}</li>
@empty
    <p>No users</p>
@endforelse

@while (true)
    <p>I'm looping forever.</p>
@endwhile
```

### Blade Components:
```php
<!-- Creating a component -->
php artisan make:component Alert

<!-- Component class: app/View/Components/Alert.php -->
<?php

namespace App\View\Components;

use Illuminate\View\Component;

class Alert extends Component
{
    public $type;
    public $message;

    public function __construct($type, $message)
    {
        $this->type = $type;
        $this->message = $message;
    }

    public function render()
    {
        return view('components.alert');
    }
}

<!-- Component view: resources/views/components/alert.blade.php -->
<div class="alert alert-{{ $type }}">
    {{ $message }}
</div>

<!-- Using the component -->
<x-alert type="success" message="Operation completed!" />
```

### Layouts and Inheritance:
```php
<!-- resources/views/layouts/app.blade.php -->
<html>
<head>
    <title>{{ $title ?? 'Laravel App' }}</title>
</head>
<body>
    <header>
        <!-- Header content -->
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <!-- Footer content -->
    </footer>
</body>
</html>

<!-- resources/views/home.blade.php -->
@extends('layouts.app')

@section('title', 'Home Page')

@section('content')
    <h1>Welcome to our application!</h1>
@endsection
```

---

## Database & Eloquent ORM

Laravel's Eloquent ORM provides a beautiful, simple ActiveRecord implementation for working with your database.

### Configuration:
Database configuration is stored in `config/database.php` and `.env` file.

### .env Configuration:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Raw Queries:
```php
use Illuminate\Support\Facades\DB;

// Select
$users = DB::select('select * from users where active = ?', [1]);

// Insert
DB::insert('insert into users (id, name) values (?, ?)', [1, 'Dayle']);

// Update
DB::update('update users set votes = 100 where name = ?', ['John']);

// Delete
DB::delete('delete from users where votes = ?',[100]);
```

---

## Migrations

Migrations are like version control for your database.

### Creating Migrations:
```bash
php artisan make:migration create_users_table
php artisan make:migration add_votes_to_users_table --table=users
```

### Migration Structure:
```php
// database/migrations/xxxx_xx_xx_xxxxxx_create_users_table.php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsersTable extends Migration
{
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('users');
    }
}
```

### Running Migrations:
```bash
php artisan migrate              # Run all pending migrations
php artisan migrate:rollback     # Rollback last migration
php artisan migrate:reset        # Rollback all migrations
php artisan migrate:refresh      # Reset and re-run all migrations
php artisan migrate:fresh        # Drop all tables and re-run all migrations
```

---

## Models

Models are stored in `app/Models/` directory and represent database tables.

### Creating Models:
```bash
php artisan make:model User
php artisan make:model Post -m    # Create model with migration
php artisan make:model Post -mf   # Create model with migration and factory
```

### Basic Model:
```php
// app/Models/User.php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class User extends Model
{
    use HasFactory;

    // Specify the table name (if different from plural model name)
    protected $table = 'users';

    // Specify the primary key
    protected $primaryKey = 'id';

    // Specify if the primary key is auto-incrementing
    public $incrementing = true;

    // Specify the key type
    protected $keyType = 'int';

    // Automatically maintain created_at and updated_at
    public $timestamps = true;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Hidden attributes (won't be included in JSON representation)
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Attributes to cast to native types
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
```

---

## Relationships

Eloquent relationships define how models relate to each other.

### One to One:
```php
// User model
class User extends Model
{
    public function phone()
    {
        return $this->hasOne(Phone::class);
    }
}

// Phone model
class Phone extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// Usage
$user = User::find(1);
$phone = $user->phone; // Get user's phone
```

### One to Many:
```php
// User model
class User extends Model
{
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}

// Post model
class Post extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// Usage
$user = User::find(1);
$posts = $user->posts; // Get all user's posts

foreach ($posts as $post) {
    echo $post->title;
}
```

### Many to Many:
```php
// User model
class User extends Model
{
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }
}

// Role model
class Role extends Model
{
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}

// Intermediate table: role_user (user_id, role_id)

// Usage
$user = User::find(1);
$roles = $user->roles;

foreach ($roles as $role) {
    echo $role->name;
}
```

### Has Many Through:
```php
// Country model
class Country extends Model
{
    public function posts()
    {
        return $this->hasManyThrough(Post::class, User::class);
    }
}
```

---

## Authentication

Laravel provides built-in authentication features.

### Laravel Breeze (Simple, minimal auth scaffolding):
```bash
composer require laravel/breeze --dev
php artisan breeze:install
npm install
npm run dev
```

### Laravel Jetstream (More feature-rich):
```bash
composer require laravel/jetstream
php artisan jetstream:install inertia
npm install
npm run dev
```

### Manual Authentication:
```php
use Illuminate\Support\Facades\Auth;

// Login
if (Auth::attempt(['email' => $email, 'password' => $password])) {
    return redirect()->intended('dashboard');
}

// Logout
Auth::logout();

// Check authentication
if (Auth::check()) {
    // User is authenticated
}

// Get authenticated user
$user = Auth::user();
$id = Auth::id();
```

### Authentication Middleware:
```php
// In routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index']);
});

// In controllers
public function __construct()
{
    $this->middleware('auth');
}
```

---

## Middleware

Middleware provides a convenient mechanism for inspecting and filtering HTTP requests entering your application.

### Creating Middleware:
```bash
php artisan make:middleware EnsureTokenIsValid
```

### Middleware Class:
```php
// app/Http/Middleware/EnsureTokenIsValid.php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class EnsureTokenIsValid
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->input('token') !== 'my-secret-token') {
            return redirect('home');
        }

        return $next($request);
    }
}
```

### Registering Middleware:
```php
// app/Http/Kernel.php
protected $routeMiddleware = [
    // ... other middleware
    'token' => \App\Http\Middleware\EnsureTokenIsValid::class,
];

// In routes
Route::get('/profile', function () {
    // Only accessible with valid token
})->middleware('token');
```

### Middleware Parameters:
```php
// Middleware with parameters
public function handle(Request $request, Closure $next, $role)
{
    if (! $request->user()->hasRole($role)) {
        // Redirect...
    }

    return $next($request);
}

// In routes
Route::put('/post/{id}', function ($id) {
    // Only users with 'editor' role can access
})->middleware('role:editor');
```

---

## Validation

Laravel provides several different approaches to validate incoming data.

### Form Request Validation:
```bash
php artisan make:request StorePostRequest
```

```php
// app/Http/Requests/StorePostRequest.php
<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePostRequest extends FormRequest
{
    public function authorize()
    {
        return true; // Change to implement authorization logic
    }

    public function rules()
    {
        return [
            'title' => 'required|unique:posts|max:255',
            'body' => 'required',
            'publish_at' => 'nullable|date',
        ];
    }

    public function messages()
    {
        return [
            'title.required' => 'A title is required',
            'body.required' => 'A message is required',
        ];
    }
}
```

### Using Form Request:
```php
// In controller
public function store(StorePostRequest $request)
{
    // The incoming request is valid...

    // Get validated data
    $validated = $request->validated();

    // Store post logic here
}
```

### Manual Validation:
```php
use Illuminate\Support\Facades\Validator;

$validator = Validator::make($request->all(), [
    'title' => 'required|unique:posts|max:255',
    'body' => 'required',
]);

if ($validator->fails()) {
    return redirect('post/create')
                ->withErrors($validator)
                ->withInput();
}
```

### Validation in Controller:
```php
public function store(Request $request)
{
    $request->validate([
        'title' => 'required|unique:posts|max:255',
        'body' => 'required',
    ]);

    // Store the blog post...
}
```

---

## API Resources

API Resources transform your models and model collections into JSON.

### Creating API Resources:
```bash
php artisan make:resource UserResource
php artisan make:resource UserCollection
```

### Resource Class:
```php
// app/Http/Resources/UserResource.php
<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'posts' => PostResource::collection($this->posts),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }

    public function with($request)
    {
        return [
            'meta' => [
                'key' => 'value',
            ],
        ];
    }
}
```

### Using Resources:
```php
// In controller
use App\Http\Resources\UserResource;
use App\Http\Resources\UserCollection;

// Single resource
return new UserResource(User::find(1));

// Resource collection
return new UserCollection(User::all());

// Or directly in routes
Route::get('/users', function () {
    return UserResource::collection(User::all());
});
```

---

## File Storage

Laravel provides a powerful filesystem abstraction.

### Configuration:
```env
FILESYSTEM_DISK=local
# or
FILESYSTEM_DISK=s3
```

### Storing Files:
```php
// Store file
$path = $request->file('avatar')->store('avatars');
// or
$path = $request->file('avatar')->storeAs('avatars', 'filename.jpg');

// Store with specific disk
$path = $request->file('avatar')->store('avatars', 's3');

// Store with custom name
$path = $request->file('avatar')->storeAs(
    'avatars', $request->user()->id.'.jpg'
);
```

### Retrieving Files:
```php
// Get file contents
$contents = Storage::get('file.jpg');

// Check if file exists
$exists = Storage::exists('file.jpg');

// Get file URL
$url = Storage::url('file.jpg');

// Get temporary URL (for S3)
$url = Storage::temporaryUrl(
    'file.jpg', now()->addMinutes(5)
);
```

### Deleting Files:
```php
// Delete single file
Storage::delete('file.jpg');

// Delete multiple files
Storage::delete(['file1.jpg', 'file2.jpg']);
```

---

## Mail

Laravel provides a clean, simple API for sending emails.

### Configuration:
```env
MAIL_MAILER=smtp
MAIL_HOST=mailhog
MAIL_PORT=1025
MAIL_USERNAME=null
MAIL_PASSWORD=null
MAIL_ENCRYPTION=null
MAIL_FROM_ADDRESS="hello@example.com"
MAIL_FROM_NAME="${APP_NAME}"
```

### Generating Mailables:
```bash
php artisan make:mail OrderShipped
```

### Mailable Class:
```php
// app/Mail/OrderShipped.php
<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class OrderShipped extends Mailable
{
    use Queueable, SerializesModels;

    public $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function build()
    {
        return $this->view('emails.orders.shipped')
                    ->with([
                        'orderName' => $this->order->name,
                        'orderPrice' => $this->order->price,
                    ]);
    }
}
```

### Email Template:
```php
<!-- resources/views/emails/orders/shipped.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Order Shipped</title>
</head>
<body>
    <h1>Thanks for your order!</h1>
    
    <p>
        Your order {{ $orderName }} for {{ $orderPrice }} has been shipped!
    </p>
</body>
</html>
```

### Sending Mail:
```php
use App\Mail\OrderShipped;
use Illuminate\Support\Facades\Mail;

// Send immediately
Mail::to($request->user())->send(new OrderShipped($order));

// Send with cc and bcc
Mail::to($request->user())
    ->cc($moreUsers)
    ->bcc($evenMoreUsers)
    ->send(new OrderShipped($order));

// Queue mail
Mail::to($request->user())
    ->queue(new OrderShipped($order));
```

---

## Testing

Laravel provides powerful testing capabilities.

### Creating Tests:
```bash
php artisan make:test UserTest
php artisan make:test UserTest --unit
```

### Feature Test:
```php
// tests/Feature/UserTest.php
<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function users_can_view_their_profile()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
                         ->get('/profile');

        $response->assertStatus(200);
        $response->assertSee($user->name);
    }

    /** @test */
    public function guests_cannot_view_profiles()
    {
        $response = $this->get('/profile');

        $response->assertRedirect('/login');
    }
}
```

### Unit Test:
```php
// tests/Unit/UserTest.php
<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class UserTest extends TestCase
{
    /** @test */
    public function true_is_true()
    {
        $this->assertTrue(true);
    }
}
```

### Running Tests:
```bash
php artisan test
php artisan test --filter=UserTest
```

---

## Deployment

### Server Requirements:
- PHP >= 8.0
- BCMath PHP Extension
- Ctype PHP Extension
- cURL PHP Extension
- DOM PHP Extension
- Fileinfo PHP Extension
- JSON PHP Extension
- Mbstring PHP Extension
- OpenSSL PHP Extension
- PCRE PHP Extension
- PDO PHP Extension
- Tokenizer PHP Extension
- XML PHP Extension

### Optimization Commands:
```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### Deployment Process:
1. Upload code to server
2. Install dependencies: `composer install --no-dev`
3. Run migrations: `php artisan migrate --force`
4. Cache configurations: `php artisan config:cache`
5. Cache routes: `php artisan route:cache`
6. Cache views: `php artisan view:cache`

---

## Laravel Cheat Sheet

### Artisan Commands:
```bash
# Application
php artisan serve
php artisan key:generate
php artisan storage:link

# Database
php artisan migrate
php artisan migrate:fresh
php artisan db:seed

# Models & Controllers
php artisan make:model Post -mf
php artisan make:controller PostController --resource

# Authentication
php artisan make:policy PostPolicy --model=Post

# Testing
php artisan make:test PostTest
php artisan test

# Caching
php artisan config:cache
php artisan route:cache
```

### Route Helpers:
```php
// Generate URLs
$url = route('profile'); // Named route
$url = action([UserController::class, 'index']); // Controller action

// Redirect helpers
return redirect()->route('profile');
return back(); // Previous page
return redirect()->away('https://laravel.com');
```

### Validation Rules:
```php
[
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users',
    'password' => 'required|min:8|confirmed',
    'age' => 'numeric|between:1,100',
    'avatar' => 'image|mimes:jpeg,png|max:2048',
    'website' => 'nullable|url',
    'active' => 'boolean',
]
```

### Blade Directives:
```php
{{-- Comments --}}
{{-- This comment will not be present in the rendered HTML --}}

{{-- Echoing data --}}
{{ $variable }}
{!! $unescaped !!}

{{-- Control structures --}}
@if (count($records) === 1)
    Single record
@elseif (count($records) > 1)
    Many records
@else
    No records
@endif

@unless (Auth::check())
    You are not signed in.
@endunless

@isset($records)
    // $records is defined and is not null...
@endisset

@empty($records)
    // $records is "empty"...
@endempty

{{-- Loops --}}
@for ($i = 0; $i < 10; $i++)
    The current value is {{ $i }}
@endfor

@foreach ($users as $user)
    <p>This is user {{ $user->id }}</p>
@endforeach

@forelse ($users as $user)
    <li>{{ $user->name }}</li>
@empty
    <p>No users</p>
@endforelse

@while (true)
    <p>I'm looping forever.</p>
@endwhile

{{-- Include sub-views --}}
@include('shared.errors')
@include('view.name', ['some' => 'data'])

{{-- Authentication --}}
@auth
    // The user is authenticated...
@endauth

@guest
    // The user is not authenticated...
@endguest
```

### Eloquent ORM:
```php
// Retrieving models
$flights = App\Models\Flight::all();
$flight = App\Models\Flight::find(1);
$flight = App\Models\Flight::where('active', 1)->first();

// Creating models
$flight = new Flight;
$flight->name = $request->name;
$flight->save();

// Mass assignment
Flight::create($request->all());

// Updating models
$flight = Flight::find(1);
$flight->name = 'New Flight Name';
$flight->save();

// Mass update
Flight::where('active', 1)->update(['delayed' => 1]);

// Deleting models
$flight = Flight::find(1);
$flight->delete();

// Mass delete
Flight::destroy(1);
Flight::destroy([1, 2, 3]);
Flight::where('active', 0)->delete();

// Soft deletes
use Illuminate\Database\Eloquent\SoftDeletes;

class Flight extends Model
{
    use SoftDeletes;
}
```

This comprehensive guide covers the essential aspects of Laravel development from basic concepts to intermediate features. Use it as a reference while building your Laravel applications.