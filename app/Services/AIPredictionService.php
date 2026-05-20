<?php

namespace App\Services;

use App\Models\Invoice;
use App\Models\Bill;
use App\Models\Lead;
use App\Models\Company;
use Illuminate\Support\Facades\DB;

class AIPredictionService
{
    /**
     * Predict revenue for next N months based on trend
     */
    public function predictRevenue(Company $company, int $monthsAhead = 3): array
    {
        // Get historical revenue data (last 6 months)
        $historicalData = $this->getMonthlyRevenue($company, 6);
        
        if (count($historicalData) < 3) {
            return [
                'predicted' => $historicalData[array_key_last($historicalData)] ?? 0,
                'confidence' => 0.3,
                'trend' => 'stable',
            ];
        }

        // Simple linear regression for prediction
        $trend = $this->calculateTrend($historicalData);
        $lastValue = end($historicalData);
        $predicted = $lastValue + ($trend * $monthsAhead);
        
        return [
            'predicted' => max(0, $predicted),
            'confidence' => min(0.9, 0.5 + (count($historicalData) * 0.05)),
            'trend' => $trend > 100 ? 'increasing' : ($trend < -100 ? 'decreasing' : 'stable'),
            'historical' => $historicalData,
        ];
    }

    /**
     * Detect anomalies in financial data
     */
    public function detectAnomalies(Company $company): array
    {
        $currentMonth = Invoice::byCompany($company->id)
            ->where('status', 'paid')
            ->whereMonth('created_at', now()->month)
            ->sum('total');

        $avgLast3Months = Invoice::byCompany($company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [now()->subMonths(3), now()])
            ->avg('total') ?? 0;

        $anomalies = [];
        
        if ($avgLast3Months > 0) {
            $deviation = abs($currentMonth - $avgLast3Months) / $avgLast3Months;
            
            if ($deviation > 0.3) { // 30% deviation
                $anomalies[] = [
                    'type' => $currentMonth > $avgLast3Months ? 'spike' : 'drop',
                    'metric' => 'revenue',
                    'current' => $currentMonth,
                    'expected' => $avgLast3Months,
                    'deviation' => round($deviation * 100, 1),
                ];
            }
        }

        return $anomalies;
    }

    /**
     * Predict cash flow for next month
     */
    public function predictCashFlow(Company $company): array
    {
        $avgInflow = Invoice::byCompany($company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [now()->subMonths(3), now()])
            ->avg('total') ?? 0;

        $avgOutflow = Bill::byCompany($company->id)
            ->where('status', 'paid')
            ->whereBetween('created_at', [now()->subMonths(3), now()])
            ->avg('total') ?? 0;

        $predictedInflow = $avgInflow * 1.05; // Assume 5% growth
        $predictedOutflow = $avgOutflow * 1.02; // Assume 2% increase
        $netCashFlow = $predictedInflow - $predictedOutflow;

        return [
            'predicted_inflow' => round($predictedInflow, 2),
            'predicted_outflow' => round($predictedOutflow, 2),
            'net_cash_flow' => round($netCashFlow, 2),
            'confidence' => 0.7,
        ];
    }

    /**
     * Get lead conversion prediction
     */
    public function predictLeadConversion(Company $company): array
    {
        $totalLeads = Lead::byCompany($company->id)->count();
        $convertedLeads = Lead::byCompany($company->id)
            ->whereIn('status', ['converted', 'customer'])
            ->count();

        $conversionRate = $totalLeads > 0 ? ($convertedLeads / $totalLeads) * 100 : 0;
        
        $newLeadsThisMonth = Lead::byCompany($company->id)
            ->whereMonth('created_at', now()->month)
            ->count();

        $predictedConversions = round($newLeadsThisMonth * ($conversionRate / 100));

        return [
            'conversion_rate' => round($conversionRate, 1),
            'new_leads_this_month' => $newLeadsThisMonth,
            'predicted_conversions' => $predictedConversions,
            'total_leads' => $totalLeads,
            'converted_leads' => $convertedLeads,
        ];
    }

    /**
     * Get full predictive dashboard insights
     */
    public function getPredictiveInsights(Company $company): array
    {
        return [
            'revenue_forecast' => $this->predictRevenue($company),
            'cash_flow_forecast' => $this->predictCashFlow($company),
            'lead_conversion' => $this->predictLeadConversion($company),
            'anomalies' => $this->detectAnomalies($company),
        ];
    }

    private function getMonthlyRevenue(Company $company, int $months): array
    {
        $data = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $revenue = Invoice::byCompany($company->id)
                ->where('status', 'paid')
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->sum('total');
            $data[$date->format('M Y')] = $revenue;
        }
        return $data;
    }

    private function calculateTrend(array $data): float
    {
        $values = array_values($data);
        $count = count($values);
        
        if ($count < 2) return 0;
        
        // Simple trend: compare first half vs second half
        $firstHalf = array_slice($values, 0, floor($count / 2));
        $secondHalf = array_slice($values, ceil($count / 2));
        
        $firstAvg = array_sum($firstHalf) / count($firstHalf);
        $secondAvg = array_sum($secondHalf) / count($secondHalf);
        
        return $secondAvg - $firstAvg;
    }
}
