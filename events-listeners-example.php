<?php

// This is an example of what Laravel events and listeners would look like
// In a real Laravel app, this would be in app/Events/ and app/Listeners/

namespace App\Events;

use App\Models\User;
use App\Models\Post;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Broadcasting\PresenceChannel;
use Illuminate\Broadcasting\PrivateChannel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

// User registered event
class UserRegistered
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;

    /**
     * Create a new event instance.
     *
     * @param  \App\Models\User  $user
     * @return void
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('channel-name');
    }
}

// Post published event
class PostPublished
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $post;

    /**
     * Create a new event instance.
     *
     * @param  \App\Models\Post  $post
     * @return void
     */
    public function __construct(Post $post)
    {
        $this->post = $post;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('post.'.$this->post->id);
    }
}

// User logged in event
class UserLoggedIn
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $ipAddress;

    /**
     * Create a new event instance.
     *
     * @param  \App\Models\User  $user
     * @param  string  $ipAddress
     * @return void
     */
    public function __construct(User $user, $ipAddress)
    {
        $this->user = $user;
        $this->ipAddress = $ipAddress;
    }

    /**
     * Get the channels the event should broadcast on.
     *
     * @return \Illuminate\Broadcasting\Channel|array
     */
    public function broadcastOn()
    {
        return new PrivateChannel('user.'.$this->user->id);
    }
}

<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use App\Events\PostPublished;
use App\Events\UserLoggedIn;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

// Send welcome email listener
class SendWelcomeEmail
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  UserRegistered  $event
     * @return void
     */
    public function handle(UserRegistered $event)
    {
        // Send welcome email to the user
        Mail::to($event->user->email)->send(new \App\Mail\WelcomeEmail($event->user));
    }
}

// Notify followers listener
class NotifyFollowers
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  PostPublished  $event
     * @return void
     */
    public function handle(PostPublished $event)
    {
        // Notify followers about the new post
        $followers = $event->post->user->followers;
        
        foreach ($followers as $follower) {
            // Send notification
            $follower->notify(new \App\Notifications\NewPostPublished($event->post));
        }
    }
}

// Log user login listener
class LogUserLogin
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  UserLoggedIn  $event
     * @return void
     */
    public function handle(UserLoggedIn $event)
    {
        // Log the user login
        \Log::info('User logged in', [
            'user_id' => $event->user->id,
            'ip_address' => $event->ipAddress,
            'timestamp' => now(),
        ]);
        
        // Update last login timestamp
        $event->user->update(['last_login_at' => now()]);
    }
}

// Update user activity listener
class UpdateUserActivity
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  UserLoggedIn  $event
     * @return void
     */
    public function handle(UserLoggedIn $event)
    {
        // Update user's last activity timestamp
        $event->user->update(['last_activity_at' => now()]);
    }
}