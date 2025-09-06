# Laravel Cheat Sheet

## Artisan Commands

### Application
```bash
php artisan list                    # List all available commands
php artisan serve                   # Start development server
php artisan serve --host=0.0.0.0 --port=8000  # Start server with custom host and port
php artisan key:generate            # Generate application key
php artisan storage:link            # Create symbolic link from public/storage to storage/app/public
php artisan up                      # Bring app out of maintenance mode
php artisan down                    # Put app into maintenance mode
php artisan down --message="Upgrading Database" --retry=60  # Custom maintenance message
```

### Database
```bash
php artisan migrate                 # Run migrations
php artisan migrate --force         # Run migrations in production
php artisan migrate:rollback        # Rollback last migration
php artisan migrate:reset           # Rollback all migrations
php artisan migrate:refresh         # Reset and re-run all migrations
php artisan migrate:fresh           # Drop all tables and re-run all migrations
php artisan make:migration create_posts_table  # Create new migration
php artisan make:migration add_votes_to_posts_table --table=posts  # Create migration for existing table
php artisan db:seed                 # Seed database
php artisan db:seed --class=UserSeeder  # Run specific seeder
```

### Models & Controllers
```bash
php artisan make:model Post         # Create model
php artisan make:model Post -m      # Create model with migration
php artisan make:model Post -mf     # Create model with migration and factory
php artisan make:model Post -mfsc   # Create model with migration, factory, seeder, and controller
php artisan make:controller PostController  # Create controller
php artisan make:controller PostController --resource  # Create resource controller
php artisan make:controller API/PostController --api  # Create API controller
```

### Authentication
```bash
php artisan make:policy PostPolicy --model=Post  # Create policy for model
```

### Testing
```bash
php artisan make:test PostTest      # Create feature test
php artisan make:test PostTest --unit  # Create unit test
php artisan test                    # Run tests
php artisan test --filter=PostTest  # Run specific test
```

### Caching
```bash
php artisan config:cache            # Cache configuration
php artisan config:clear            # Clear configuration cache
php artisan route:cache             # Cache routes
php artisan route:clear             # Clear route cache
php artisan view:cache              # Cache views
php artisan view:clear              # Clear view cache
php artisan event:cache             # Cache events and listeners
php artisan event:clear             # Clear event cache
```

## Routing

### Basic Routes
```php
Route::get('/users', function () {
    return 'Users list';
});

Route::post('/users', function () {
    // Create user
});

Route::put('/users/{id}', function ($id) {
    // Update user
});

Route::delete('/users/{id}', function ($id) {
    // Delete user
});

Route::match(['get', 'post'], '/users', function () {
    // Handle both GET and POST requests
});

Route::any('/users', function () {
    // Handle all HTTP methods
});
```

### Route Parameters
```php
Route::get('/user/{id}', function ($id) {
    return 'User '.$id;
});

Route::get('/user/{id?}', function ($id = null) {
    return $id ? 'User '.$id : 'All users';
})->where('id', '[0-9]+');

Route::get('/posts/{id}/{slug}', function ($id, $slug) {
    // Multiple parameters
});
```

### Named Routes
```php
Route::get('/user/profile', function () {
    // Route logic
})->name('profile');

// Generate URLs
$url = route('profile');
$redirect = redirect()->route('profile');

// For routes with parameters
$url = route('profile', ['id' => 1]);
```

### Route Groups
```php
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        // Uses Auth Middleware
    });
    
    Route::get('/settings', function () {
        // Uses Auth Middleware
    });
});

Route::prefix('admin')->group(function () {
    Route::get('/users', function () {
        // URL: /admin/users
    });
});

Route::name('admin.')->group(function () {
    Route::get('/users', function () {
        // Route name: admin.users
    })->name('users');
});
```

## Controllers

### Resource Controller
```php
Route::resource('posts', PostController::class);

// Creates these routes:
// GET /posts                 index
// GET /posts/create          create
// POST /posts                store
// GET /posts/{post}          show
// GET /posts/{post}/edit     edit
// PUT/PATCH /posts/{post}    update
// DELETE /posts/{post}       destroy
```

### Controller Methods
```php
class PostController extends Controller
{
    public function index()
    {
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|unique:posts|max:255',
            'body' => 'required',
        ]);

        $post = Post::create($validated);
        return redirect('/posts');
    }

    public function show($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.show', compact('post'));
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit', compact('post'));
    }

    public function update(Request $request, $id)
    {
        $post = Post::findOrFail($id);
        
        $validated = $request->validate([
            'title' => 'required|unique:posts,title,'.$post->id.'|max:255',
            'body' => 'required',
        ]);

        $post->update($validated);
        return redirect('/posts');
    }

    public function destroy($id)
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return redirect('/posts');
    }
}
```

## Blade Templates

### Displaying Data
```php
{{ $variable }}           # Echo data (escaped)
{!! $variable !!}         # Echo data (unescaped)
{{ $variable ?? 'default' }}  # Default value
```

### Control Structures
```php
@if (count($records) === 1)
    I have one record!
@elseif (count($records) > 1)
    I have multiple records!
@else
    I don't have any records!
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
```

### Loops
```php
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

### Including Sub-views
```php
@include('shared.errors')
@include('view.name', ['some' => 'data'])
```

### Components
```php
{{-- Define component --}}
@props(['type' => 'info', 'message'])

<div class="alert alert-{{ $type }}">
    {{ $message }}
</div>

{{-- Use component --}}
<x-alert type="error" message="Something went wrong!" />
```

## Database & Eloquent ORM

### Model Definition
```php
class Post extends Model
{
    protected $fillable = ['title', 'content', 'user_id'];
    protected $hidden = ['password'];
    protected $casts = [
        'published_at' => 'datetime',
        'is_active' => 'boolean',
    ];
    
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
```

### Querying
```php
// Retrieving models
$posts = Post::all();
$post = Post::find(1);
$post = Post::where('active', 1)->first();
$post = Post::findOrFail(1);

// Aggregates
$count = Post::where('active', 1)->count();
$max = Post::max('price');

// Ordering
$posts = Post::orderBy('created_at', 'desc')->get();

// Pagination
$posts = Post::paginate(15);
$posts = Post::where('active', 1)->paginate(15);
```

### Inserting & Updating
```php
// Create
$post = new Post;
$post->title = $request->title;
$post->content = $request->content;
$post->save();

// Mass assignment
Post::create($request->all());

// Update
$post = Post::find(1);
$post->title = 'New Title';
$post->save();

// Mass update
Post::where('active', 1)->update(['delayed' => 1]);

// Delete
$post = Post::find(1);
$post->delete();

// Mass delete
Post::destroy(1);
Post::destroy([1, 2, 3]);
Post::where('active', 0)->delete();
```

## Validation

### Validation Rules
```php
[
    'name' => 'required|string|max:255',
    'email' => 'required|email|unique:users,email,'.$user->id,
    'password' => 'required|min:8|confirmed',
    'age' => 'numeric|between:1,100',
    'avatar' => 'image|mimes:jpeg,png|max:2048',
    'website' => 'nullable|url',
    'active' => 'boolean',
    'published_at' => 'nullable|date',
    'tags' => 'array',
    'tags.*' => 'exists:tags,id',
]
```

### In Controller
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required|unique:posts|max:255',
        'body' => 'required',
    ]);

    $post = Post::create($validated);
    return redirect('/posts');
}
```

### Form Request Validation
```php
class StorePostRequest extends FormRequest
{
    public function authorize()
    {
        return true;
    }

    public function rules()
    {
        return [
            'title' => 'required|unique:posts|max:255',
            'body' => 'required',
        ];
    }
}

// In controller
public function store(StorePostRequest $request)
{
    // Validation passed automatically
    $validated = $request->validated();
}
```

## Authentication

### Checking Authentication
```php
if (Auth::check()) {
    // User is authenticated
}

if (Auth::guest()) {
    // User is not authenticated
}

$user = Auth::user();
$id = Auth::id();
```

### Manual Authentication
```php
if (Auth::attempt(['email' => $email, 'password' => $password])) {
    // Authentication passed
    return redirect()->intended('dashboard');
}

Auth::logout();
```

### Middleware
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

## File Storage

### Storing Files
```php
$path = $request->file('avatar')->store('avatars');
$path = $request->file('avatar')->storeAs('avatars', 'filename.jpg');
$path = $request->file('avatar')->store('avatars', 's3');
```

### Retrieving Files
```php
$contents = Storage::get('file.jpg');
$exists = Storage::exists('file.jpg');
$url = Storage::url('file.jpg');
```

## Mail

### Sending Mail
```php
Mail::to($request->user())->send(new OrderShipped($order));

Mail::to($request->user())
    ->cc($moreUsers)
    ->bcc($evenMoreUsers)
    ->send(new OrderShipped($order));
```

### Queueing Mail
```php
Mail::to($request->user())->queue(new OrderShipped($order));
Mail::to($request->user())->later(now()->addMinutes(10), new OrderShipped($order));
```

## API Resources

### Creating Resources
```bash
php artisan make:resource UserResource
php artisan make:resource UserCollection
```

### Resource Class
```php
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
}
```

## Testing

### Feature Test Example
```php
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
}
```

### Running Tests
```bash
php artisan test
php artisan test --filter=UserTest
php artisan test --group=feature
```

## Queues

### Creating Jobs
```bash
php artisan make:job ProcessPodcast
```

### Job Class
```php
class ProcessPodcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $podcast;

    public function __construct($podcast)
    {
        $this->podcast = $podcast;
    }

    public function handle()
    {
        // Process the podcast
    }
}
```

### Dispatching Jobs
```php
// Dispatch immediately
ProcessPodcast::dispatch($podcast);

// Dispatch with delay
ProcessPodcast::dispatch($podcast)->delay(now()->addMinutes(10));

// Dispatch to specific queue
ProcessPodcast::dispatch($podcast)->onQueue('processing');
```

## Events

### Creating Events
```bash
php artisan make:event PodcastProcessed
```

### Event Class
```php
class PodcastProcessed
{
    use Dispatchable, SerializesModels;

    public $podcast;

    public function __construct($podcast)
    {
        $this->podcast = $podcast;
    }
}
```

### Dispatching Events
```php
event(new PodcastProcessed($podcast));
```

## Broadcasting

### Broadcasting Events
```php
class PodcastProcessed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public function broadcastOn()
    {
        return new PrivateChannel('user.'.$this->podcast->user->id);
    }
}
```

## Caching

### Cache Usage
```php
// Store
Cache::put('key', 'value', $minutes);
Cache::put('key', 'value', now()->addHours(1));

// Retrieve
$value = Cache::get('key');
$value = Cache::get('key', 'default');

// Check existence
if (Cache::has('key')) {
    // Key exists
}

// Delete
Cache::forget('key');
```

This cheat sheet covers the most important Laravel concepts and features. Use it as a quick reference while developing your Laravel applications.