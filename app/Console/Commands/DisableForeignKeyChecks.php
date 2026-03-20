<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DisableForeignKeyChecks extends Command
{
    protected $signature = 'db:disable-fk';
    protected $description = 'Disable foreign key checks temporarily';

    public function handle()
    {
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        $this->info('✅ Foreign key checks disabled');
        return 0;
    }
}
