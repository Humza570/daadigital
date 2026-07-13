<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class ProcessFileUpload implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $mainfilePath;
    public $productName;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($mainfilePath, $productName)
    {
        $this->mainfilePath = $mainfilePath;
        $this->productName = $productName;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        // Process the file (e.g., move it to final destination, save record in DB)
        $finalPath = 'storage/mainfiles/' . basename($this->mainfilePath);

        // Move file to the final location
        Storage::move($this->mainfilePath, $finalPath);

        // Additional processing (e.g., DB record update, thumbnail creation, etc.)
        // You can insert logic here as needed for your project.
    }
}
