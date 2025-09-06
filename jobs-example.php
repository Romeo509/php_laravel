<?php

// This is an example of what Laravel jobs would look like
// In a real Laravel app, this would be in app/Jobs/

namespace App\Jobs;

use App\Models\User;
use App\Models\Post;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

// Send welcome email job
class SendWelcomeEmail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $user;

    /**
     * Create a new job instance.
     *
     * @param  \App\Models\User  $user
     * @return void
     */
    public function __construct(User $user)
    {
        $this->user = $user;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Send welcome email
        Mail::to($this->user->email)->send(new \App\Mail\WelcomeEmail($this->user));
    }
}

// Process podcast upload job
class ProcessPodcast implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $podcast;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 120;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 3;

    /**
     * Create a new job instance.
     *
     * @param  mixed  $podcast
     * @return void
     */
    public function __construct($podcast)
    {
        $this->podcast = $podcast;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Process the podcast
        $this->podcast->process();
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        // Send notification of failure, etc.
        \Log::error('Podcast processing failed: ' . $exception->getMessage(), [
            'podcast_id' => $this->podcast->id,
        ]);
    }
}

// Generate thumbnail job
class GenerateThumbnail implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $imagePath;
    protected $sizes;

    /**
     * Create a new job instance.
     *
     * @param  string  $imagePath
     * @param  array  $sizes
     * @return void
     */
    public function __construct($imagePath, $sizes = [300, 600, 900])
    {
        $this->imagePath = $imagePath;
        $this->sizes = $sizes;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Generate thumbnails of different sizes
        foreach ($this->sizes as $size) {
            // Generate thumbnail logic
            \Image::make($this->imagePath)->fit($size, $size)->save(
                str_replace('.jpg', "_{$size}.jpg", $this->imagePath)
            );
        }
    }
}

// Send newsletter job
class SendNewsletter implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $newsletter;
    protected $subscribers;

    /**
     * The number of seconds to wait before retrying the job.
     *
     * @var int
     */
    public $backoff = 3;

    /**
     * Create a new job instance.
     *
     * @param  mixed  $newsletter
     * @param  \Illuminate\Database\Eloquent\Collection  $subscribers
     * @return void
     */
    public function __construct($newsletter, $subscribers)
    {
        $this->newsletter = $newsletter;
        $this->subscribers = $subscribers;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        foreach ($this->subscribers as $subscriber) {
            // Send newsletter to each subscriber
            Mail::to($subscriber->email)->send(
                new \App\Mail\Newsletter($this->newsletter, $subscriber)
            );
            
            // Add delay between emails to avoid rate limiting
            sleep(1);
        }
    }

    /**
     * Determine the rate of incoming jobs.
     *
     * @return int
     */
    public function rateLimit()
    {
        return 10; // Max 10 jobs per minute
    }
}

// Backup database job
class BackupDatabase implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 300;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Create database backup
        $filename = 'backup_' . now()->format('Y-m-d_H-i-s') . '.sql';
        $path = storage_path('app/backups/' . $filename);
        
        // Execute mysqldump command
        $command = "mysqldump -u " . env('DB_USERNAME') . " -p" . env('DB_PASSWORD') . 
                  " " . env('DB_DATABASE') . " > " . $path;
        
        exec($command, $output, $returnCode);
        
        if ($returnCode !== 0) {
            throw new \Exception('Database backup failed');
        }
        
        // Upload to cloud storage
        \Storage::disk('s3')->putFileAs('backups', new \Illuminate\Http\File($path), $filename);
        
        // Delete local backup file
        unlink($path);
    }
}