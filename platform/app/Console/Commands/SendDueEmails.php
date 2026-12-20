<?php

namespace App\Console\Commands;

use App\Services\NurtureSender;
use Illuminate\Console\Command;

class SendDueEmails extends Command
{
    protected $signature = 'email:send-due {--overdue : Also send emails that have been waiting more than a week} {--limit=100 : How many nurture emails to process}';

    protected $description = 'Send scheduled nurture and review emails that are due';

    public function handle(NurtureSender $sender): int
    {
        $result = $sender->run(
            max(1, (int) $this->option('limit')),
            (bool) $this->option('overdue'),
        );

        if ($result['busy']) {
            $this->info('Mail send is already running.');

            return self::SUCCESS;
        }

        $this->info(
            'Processed '.$result['processed'].' nurture sends'
            .' ('.$result['sent'].' sent, '.$result['skipped'].' skipped, '.$result['failed'].' failed, '.$result['held'].' overdue held)'
            .' and '.$result['reviews'].' review notes.'
        );

        return self::SUCCESS;
    }
}
