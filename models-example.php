<?php

// This is an example of what Laravel models would look like
// In a real Laravel app, this would be in app/Models/

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Basic User model
class User extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // Hidden attributes
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // Cast attributes to native types
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // Relationship: User has many posts
    public function posts()
    {
        return $this->hasMany(Post::class);
    }

    // Relationship: User has one profile
    public function profile()
    {
        return $this->hasOne(Profile::class);
    }

    // Relationship: User belongs to many roles
    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    // Accessor: Get formatted name attribute
    public function getNameAttribute($value)
    {
        return ucfirst($value);
    }

    // Mutator: Set name attribute
    public function setNameAttribute($value)
    {
        $this->attributes['name'] = strtolower($value);
    }
}

// Post model with soft deletes
class Post extends Model
{
    use HasFactory, SoftDeletes;

    // Mass assignable attributes
    protected $fillable = [
        'title',
        'content',
        'user_id',
        'published_at',
    ];

    // Cast attributes to native types
    protected $casts = [
        'published_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'deleted_at' => 'datetime',
    ];

    // Relationship: Post belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Post has many comments
    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    // Relationship: Post belongs to many tags
    public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }

    // Scope: Published posts
    public function scopePublished($query)
    {
        return $query->whereNotNull('published_at')
                     ->where('published_at', '<=', now());
    }

    // Scope: Recent posts
    public function scopeRecent($query)
    {
        return $query->orderBy('created_at', 'desc');
    }

    // Accessor: Get excerpt of content
    public function getExcerptAttribute()
    {
        return substr($this->content, 0, 100) . '...';
    }
}

// Profile model
class Profile extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'user_id',
        'bio',
        'website',
        'twitter',
    ];

    // Relationship: Profile belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// Role model
class Role extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'description',
    ];

    // Relationship: Role belongs to many users
    public function users()
    {
        return $this->belongsToMany(User::class);
    }
}

// Comment model
class Comment extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'post_id',
        'user_id',
        'content',
    ];

    // Relationship: Comment belongs to post
    public function post()
    {
        return $this->belongsTo(Post::class);
    }

    // Relationship: Comment belongs to user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

// Tag model
class Tag extends Model
{
    use HasFactory;

    // Mass assignable attributes
    protected $fillable = [
        'name',
        'slug',
    ];

    // Relationship: Tag belongs to many posts
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}