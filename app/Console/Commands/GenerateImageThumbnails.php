<?php

namespace App\Console\Commands;

use App\Models\Galeri;
use Illuminate\Console\Command;

class GenerateImageThumbnails extends Command
{
    protected $signature = 'galeri:thumbnails';
    protected $description = 'Generate thumbnails for existing gallery images';

    public function handle()
    {
        $this->info('Generating thumbnails...');
        
        $galleries = Galeri::all();
        $bar = $this->output->createProgressBar(count($galleries));
        
        foreach ($galleries as $gallery) {
            // This will trigger thumbnail generation through the accessor
            $gallery->thumbnail_url;
            $bar->advance();
        }
        
        $bar->finish();
        $this->newLine();
        $this->info('Thumbnails generated successfully!');
        
        return Command::SUCCESS;
    }
} 