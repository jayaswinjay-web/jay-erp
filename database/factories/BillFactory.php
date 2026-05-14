<?php

namespace Database\Factories;

use App\Models\Bill;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class BillFactory extends Factory
{
    protected $model = Bill::class;

    public function definition(): array
    {
        $statuses = ['draft', 'received', 'partial', 'paid', 'overdue', 'cancelled'];
        $subtotal = fake()->randomFloat(2, 100, 10000);
        $taxRate = fake()->randomFloat(2, 5, 20);
        $taxAmount = round($subtotal * ($taxRate / 100), 2);
        $total = $subtotal + $taxAmount;
        $amountPaid = fake()->randomFloat(2, 0, $total);
        $isPaid = $amountPaid >= $total;

        return [
            'id' => (string) Str::ulid(),
            'company_id' => null,
            'vendor_id' => null,
            'purchase_order_id' => null,
            'goods_receipt_id' => null,
            'bill_number' => 'BILL-' . fake()->unique()->numerify('######'),
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'discount_amount' => fake()->randomFloat(2, 0, 500),
            'total' => $total,
            'amount_paid' => $amountPaid,
            'amount_due' => $total - $amountPaid,
            'bill_date' => fake()->date(),
            'due_date' => fake()->dateTimeBetween('now', '+30 days'),
            'paid_at' => $isPaid ? fake()->dateTimeBetween('-30 days', 'now') : null,
            'status' => fake()->randomElement($statuses),
            'is_paid' => $isPaid,
            'created_by' => null,
            'updated_by' => null,
        ];
    }
}
