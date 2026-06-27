<?php

namespace App\Console\Commands;

use App\Models\RentalContract;
use App\Models\User;
use App\Notifications\UnitOverdueNotification;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Notification;

class CheckOverdueContracts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:check-overdue';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for active contracts that have passed their agreed return date and notify staff';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $today = Carbon::today()->toDateString();

        $overdueContracts = RentalContract::where('status', 'confirmed')
            ->whereDate('agreed_return_date', '<', $today)
            ->get();

        if ($overdueContracts->isEmpty()) {
            $this->info("No overdue contracts found.");
            return 0;
        }

        $recipients = User::role(['owner', 'admin'])->get();

        if ($recipients->isEmpty()) {
            $this->warn("No staff (owners/admins) to notify.");
            return 0;
        }

        foreach ($overdueContracts as $contract) {
            // Check if notification already sent in the last 24 hours to prevent spam, or send unconditionally for simplicity
            try {
                Notification::send($recipients, new UnitOverdueNotification($contract));
                $this->info("Notified overdue for contract: {$contract->contract_number}");
            } catch (\Throwable $e) {
                $this->error("Failed to notify for contract: {$contract->contract_number}. Error: {$e->getMessage()}");
            }
        }

        $this->info("Completed overdue checks. Total notified: " . $overdueContracts->count());
        return 0;
    }
}
