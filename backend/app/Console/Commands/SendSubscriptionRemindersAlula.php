<?php

namespace App\Console\Commands;

use Carbon\Carbon;
use Illuminate\Console\Command;
use App\Models\Kpi\Auth\Operator;
use Illuminate\Support\Facades\Mail;
use App\Mail\SubscriptionReminderMailAlula;
use Illuminate\Support\Facades\Log;

class SendSubscriptionRemindersAlula extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'alula-subscription:reminders';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send subscription reminders to users of Alula Tenants';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $remindIntervals = env('SUBSCRIPTION_REMINDER_INTERVALS', "30,27,20,15,10,5,3,2,1,28");

        $remindIntervals = explode(',', $remindIntervals);

        try {
            // Retrieve active Alula operators
            $operators = Operator::where('enabled', 1)->where("is_alula", 1)->get();

            if ($operators->isEmpty()) {
                $this->info('No operators found.');
                return Command::SUCCESS;
            }

            foreach ($operators as $operator) {
                // Fetch the first company for the operator
                $company = $operator->companies()->orderBy('id')->first();
                if (!$company) {
                    $this->warn("No company found for operator {$operator->email}");
                    continue;
                }

                // Get the company's subscription
                $subscription = $company->subscription()->first();
                if (!$subscription) {
                    $this->warn("No subscription found for company {$company->name} of operator {$operator->email}");
                    continue;
                }

                $expiryDate = Carbon::parse($subscription->end_date);
                $currentDate = Carbon::now();
                $daysRemaining = $currentDate->diffInDays($expiryDate);

                $this->info('Days remaining: ' . $daysRemaining);

                // Send reminder if within reminder intervals
                if (in_array($daysRemaining, $remindIntervals)) {
                    $tenants = $operator->companies()->get()->pluck('name', 'id')->toArray();

                    try {
                        // Send email
                        $this->info("Sending email to {$operator->email}");
                        Mail::to($operator->email)
                            ->send(new SubscriptionReminderMailAlula($daysRemaining, $tenants, $subscription));
                    } catch (\Exception $e) {
                        // Log error if email sending fails
                        $this->error("Failed to send email to {$operator->email}: " . $e->getMessage());
                        Log::info("Email sending error to {$operator->email}: " . $e->getMessage());
                    }
                }
            }

            return Command::SUCCESS;

        } catch (\Exception $e) {
            // Log general errors
            $this->error('An error occurred while processing subscription reminders: ' . $e->getMessage());
            Log::info('Subscription reminder error: ' . $e->getMessage());

            return Command::FAILURE;
        }
    }
}
