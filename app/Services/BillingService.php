<?php

namespace App\Services;

use App\Models\Company;
use App\Models\Subscription;
use App\Models\SubscriptionPlan;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\CompanySetting;
use Illuminate\Support\Facades\DB;
use Stripe\Stripe;
use Stripe\Customer as StripeCustomer;
use Stripe\Subscription as StripeSubscription;
use Stripe\PaymentIntent;
use Stripe\PaymentMethod;

class BillingService
{
    protected Stripe $stripe;
    
    public function __construct()
    {
        $this->stripe = new Stripe();
        $this->stripe->setApiKey(config('services.stripe.secret'));
    }
    
    public function createSubscription(Company $company, SubscriptionPlan $plan, string $billingCycle = 'monthly'): Subscription
    {
        return DB::transaction(function () use ($company, $plan, $billingCycle) {
            $subscription = Subscription::create([
                'company_id' => $company->id,
                'plan_id' => $plan->id,
                'status' => 'trial',
                'billing_cycle' => $billingCycle,
                'starts_at' => now(),
                'ends_at' => now()->addDays($company->settings->trial_days ?? 14),
            ]);
            
            // Create company settings with trial features
            $this->setupCompanySettings($company, $plan, true);
            
            return $subscription;
        });
    }
    
    public function activateSubscription(Subscription $subscription, string $stripeCustomerId, string $stripeSubscriptionId): Subscription
    {
        $subscription->update([
            'status' => 'active',
            'stripe_customer_id' => $stripeCustomerId,
            'stripe_subscription_id' => $stripeSubscriptionId,
            'starts_at' => now(),
            'ends_at' => $subscription->billing_cycle === 'yearly' 
                ? now()->addYear() 
                : now()->addMonth(),
        ]);
        
        return $subscription;
    }
    
    public function cancelSubscription(Subscription $subscription, bool $immediately = false): Subscription
    {
        if (!$immediately && $subscription->stripe_subscription_id) {
            try {
                $stripeSub = StripeSubscription::retrieve($subscription->stripe_subscription_id);
                $stripeSub->cancel(['cancel_at_period_end' => true]);
            } catch (\Exception $e) {
                // Stripe error, continue with local cancellation
            }
        }
        
        $subscription->update([
            'status' => 'canceled',
            'canceled_at' => now(),
            'ends_at' => $immediately 
                ? now() 
                : $subscription->ends_at,
        ]);
        
        return $subscription;
    }
    
    public function changePlan(Subscription $subscription, SubscriptionPlan $newPlan): Subscription
    {
        if ($subscription->stripe_subscription_id) {
            try {
                $stripeSub = StripeSubscription::retrieve($subscription->stripe_subscription_id);
                StripeSubscription::update($subscription->stripe_subscription_id, [
                    'items' => [['price' => $newPlan->stripe_price_id ?? $newPlan->id]],
                    'proration_behavior' => 'create_prorations',
                ]);
            } catch (\Exception $e) {
                // Continue with local update
            }
        }
        
        // Update company settings
        $company = $subscription->company;
        $this->setupCompanySettings($company, $newPlan, false);
        
        return $subscription->update(['plan_id' => $newPlan->id]) ? $subscription : $subscription->fresh();
    }
    
    public function createPaymentIntent(Subscription $subscription, float $amount, string $currency = 'usd'): PaymentIntent
    {
        $customer = $this->getOrCreateStripeCustomer($subscription->company);
        
        return PaymentIntent::create([
            'amount' => (int)($amount * 100),
            'currency' => $currency,
            'customer' => $customer->id,
            'automatic_payment_methods' => ['enabled' => true],
            'metadata' => [
                'subscription_id' => $subscription->id,
                'company_id' => $subscription->company_id,
            ],
        ]);
    }
    
    public function handleWebhook(array $payload, string $signature): array
    {
        $event = \Stripe\Webhook::constructEvent(
            $payload,
            $signature,
            config('services.stripe.webhook_secret')
        );
        
        return match ($event->type) {
            'customer.subscription.created' => $this->handleSubscriptionCreated($event),
            'customer.subscription.updated' => $this->handleSubscriptionUpdated($event),
            'customer.subscription.deleted' => $this->handleSubscriptionDeleted($event),
            'invoice.payment_succeeded' => $this->handlePaymentSucceeded($event),
            'invoice.payment_failed' => $this->handlePaymentFailed($event),
            default => ['status' => 'ignored'],
        };
    }
    
    protected function getOrCreateStripeCustomer(Company $company): StripeCustomer
    {
        $existingCustomerId = $company->stripe_customer_id;
        
        if ($existingCustomerId) {
            try {
                return StripeCustomer::retrieve($existingCustomerId);
            } catch (\Exception $e) {
                // Customer not found, create new
            }
        }
        
        $user = $company->users()->first();
        
        $customer = StripeCustomer::create([
            'email' => $user?->email ?? $company->email,
            'name' => $company->name,
            'metadata' => [
                'company_id' => $company->id,
            ],
        ]);
        
        $company->update(['stripe_customer_id' => $customer->id]);
        
        return $customer;
    }
    
    protected function setupCompanySettings(Company $company, SubscriptionPlan $plan, bool $isTrial): void
    {
        $settings = $company->settings;
        
        if (!$settings) {
            CompanySetting::create([
                'company_id' => $company->id,
                'features' => $plan->features ?? [],
                'user_limit' => $plan->limits['users'] ?? 10,
                'storage_limit_mb' => $plan->limits['storage_mb'] ?? 1024,
                'api_calls_limit' => $plan->limits['api_calls'] ?? 1000,
            ]);
        } else {
            $settings->update([
                'features' => $plan->features ?? [],
                'user_limit' => $plan->limits['users'] ?? 10,
                'storage_limit_mb' => $plan->limits['storage_mb'] ?? 1024,
                'api_calls_limit' => $plan->limits['api_calls'] ?? 1000,
            ]);
        }
    }
    
    public function checkLimits(Company $company): array
    {
        $settings = $company->settings;
        
        $users = $company->users()->count();
        $userLimit = $settings?->user_limit ?? PHP_INT_MAX;
        
        return [
            'users' => [
                'used' => $users,
                'limit' => $userLimit,
                'available' => $userLimit - $users,
                'exceeded' => $users >= $userLimit,
            ],
            'storage' => [
                'used' => $this->getStorageUsed($company),
                'limit' => $settings?->storage_limit_mb ?? 1024,
                'exceeded' => false,
            ],
        ];
    }
    
    protected function getStorageUsed(Company $company): int
    {
        // Calculate from uploads
        return 0; // Placeholder
    }
    
    protected function handleSubscriptionCreated($event): array
    {
        $stripeSub = $event->data->object;
        $subscription = Subscription::where('stripe_subscription_id', $stripeSub->id)->first();
        
        if ($subscription) {
            $subscription->update(['status' => 'active']);
        }
        
        return ['status' => 'processed'];
    }
    
    protected function handleSubscriptionUpdated($event): array
    {
        return ['status' => 'processed'];
    }
    
    protected function handleSubscriptionDeleted($event): array
    {
        $stripeSub = $event->data->object;
        $subscription = Subscription::where('stripe_subscription_id', $stripeSub->id)->first();
        
        if ($subscription) {
            $subscription->update(['status' => 'canceled']);
        }
        
        return ['status' => 'processed'];
    }
    
    protected function handlePaymentSucceeded($event): array
    {
        return ['status' => 'processed'];
    }
    
    protected function handlePaymentFailed($event): array
    {
        return ['status' => 'processed'];
    }
    
    public function generateInvoice(Subscription $subscription): Invoice
    {
        $plan = $subscription->plan;
        $company = $subscription->company;
        
        $amount = $subscription->billing_cycle === 'yearly'
            ? $plan->getYearlyPrice()
            : $plan->getMonthlyPrice();
        
        return Invoice::create([
            'company_id' => $company->id,
            'invoice_number' => $this->generateInvoiceNumber($company),
            'status' => 'draft',
            'subtotal' => $amount,
            'tax' => 0,
            'total' => $amount,
            'due_date' => now()->addDays(7),
            'description' => $plan->name . ' - ' . ($subscription->billing_cycle === 'yearly' ? 'Yearly' : 'Monthly') . ' Subscription',
        ]);
    }
    
    protected function generateInvoiceNumber(Company $company): string
    {
        $count = Invoice::where('company_id', $company->id)->count() + 1;
        return 'INV-' . str_pad($count, 6, '0', STR_PAD_LEFT);
    }
}