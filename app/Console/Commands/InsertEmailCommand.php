<?php

namespace App\Console\Commands;

use App\Managers\EmailManager;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

class InsertEmailCommand extends Command
{
    protected $signature = 'emails:insert
                        {emails_array_file_path : file with accounts credentials path or URL }';

    protected $description = 'Insert new emails from file';

    public function handle(): void
    {
        $filePath = $this->argument('emails_array_file_path');
        $mailsText = file_get_contents($filePath);
        $mails = Str::of($mailsText)->explode("\n");

        foreach ($mails as $email) {
            $emailWithPassword = Str::of($email)->explode(':');

            app(EmailManager::class)->create(email: $emailWithPassword[0], password: $emailWithPassword[1]);
        }
    }
}
