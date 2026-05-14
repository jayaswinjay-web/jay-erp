<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Payslip - {{ $employee->first_name }} {{ $employee->last_name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { width: 100%; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 20px; }
        .company-name { font-size: 24px; font-weight: bold; color: #333; }
        .payslip-title { font-size: 20px; font-weight: bold; margin: 20px 0; }
        .employee-info { background: #f5f5f5; padding: 15px; border-radius: 5px; margin-bottom: 20px; }
        .pay-table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        .pay-table th { background: #333; color: #fff; padding: 10px; text-align: left; }
        .pay-table td { padding: 8px; border-bottom: 1px solid #ddd; }
        .section-title { font-weight: bold; background: #e0e0e0; }
        .net-pay { font-size: 18px; font-weight: bold; background: #333; color: #fff; }
        .footer { margin-top: 50px; padding-top: 20px; border-top: 1px solid #ddd; font-size: 10px; color: #666; }
    </style>
</head>
<body>
    <table class="header">
        <tr>
            <td width="50%">
                @if($company->logo)
                    <img src="{{ public_path($company->logo) }}" style="max-height: 60px;">
                @endif
                <div class="company-name">{{ $company->name }}</div>
                <div>{{ $company->address_line1 }}, {{ $company->city }}</div>
                <div>Phone: {{ $company->phone }} | Email: {{ $company->email }}</div>
            </td>
            <td width="50%" align="right">
                <div class="payslip-title">PAYSLIP</div>
                <div><strong>Pay Period:</strong> {{ $payrollRun->start_date->format('M d, Y') }} - {{ $payrollRun->end_date->format('M d, Y') }}</div>
                <div><strong>Pay Date:</strong> {{ $payrollRun->payment_date->format('M d, Y') }}</div>
            </td>
        </tr>
    </table>

    <table class="employee-info" width="100%">
        <tr>
            <td width="50%">
                <strong>Employee:</strong> {{ $employee->first_name }} {{ $employee->last_name }}<br>
                <strong>Employee ID:</strong> {{ $employee->employee_id ?? 'N/A' }}<br>
                <strong>Designation:</strong> {{ $employee->designation ?? 'N/A' }}<br>
                <strong>Department:</strong> {{ $employee->department->name ?? 'N/A' }}
            </td>
            <td width="50%">
                <strong>Payroll Period:</strong> {{ $payrollRun->name }}<br>
                <strong>Payment Method:</strong> {{ ucfirst($payrollRun->payment_method ?? 'Bank Transfer') }}<br>
                <strong>Bank Account:</strong> {{ $employee->bank_account ?? 'N/A' }}
            </td>
        </tr>
    </table>

    <table class="pay-table">
        <thead>
            <tr>
                <th colspan="2">EARNINGS</th>
                <th colspan="2">DEDUCTIONS</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td width="25%">Basic Salary</td>
                <td width="25%">{{ number_format($payslip->basic_salary, 2) }}</td>
                <td width="25%">Tax</td>
                <td width="25%">{{ number_format($payslip->tax, 2) }}</td>
            </tr>
            @if($payslip->house_allowance > 0)
            <tr>
                <td>House Allowance</td>
                <td>{{ number_format($payslip->house_allowance, 2) }}</td>
                <td>Social Security</td>
                <td>{{ number_format($payslip->social_security, 2) }}</td>
            </tr>
            @endif
            @if($payslip->transport_allowance > 0)
            <tr>
                <td>Transport Allowance</td>
                <td>{{ number_format($payslip->transport_allowance, 2) }}</td>
                <td>Health Insurance</td>
                <td>{{ number_format($payslip->health_insurance, 2) }}</td>
            </tr>
            @endif
            @if($payslip->medical_allowance > 0)
            <tr>
                <td>Medical Allowance</td>
                <td>{{ number_format($payslip->medical_allowance, 2) }}</td>
                <td>Loan Repayment</td>
                <td>{{ number_format($payslip->loan_repayment, 2) }}</td>
            </tr>
            @endif
            @if($payslip->other_allowances > 0)
            <tr>
                <td>Other Allowances</td>
                <td>{{ number_format($payslip->other_allowances, 2) }}</td>
                <td>Other Deductions</td>
                <td>{{ number_format($payslip->other_deductions, 2) }}</td>
            </tr>
            @endif
            <tr class="section-title">
                <td><strong>Total Earnings</strong></td>
                <td><strong>{{ number_format($payslip->total_earnings, 2) }}</strong></td>
                <td><strong>Total Deductions</strong></td>
                <td><strong>{{ number_format($payslip->total_deductions, 2) }}</strong></td>
            </tr>
        </tbody>
    </table>

    <table class="pay-table">
        <tr class="net-pay">
            <td width="50%">NET PAY</td>
            <td width="50%" align="right">{{ number_format($payslip->net_pay, 2) }} {{ $company->currency ?? 'USD' }}</td>
        </tr>
    </table>

    @if(isset($payslip->notes) && $payslip->notes)
        <div style="margin-top: 20px;">
            <strong>Notes:</strong><br>
            {!! nl2br(e($payslip->notes)) !!}
        </div>
    @endif

    <div class="footer">
        <table width="100%">
            <tr>
                <td>{{ $company->name }} | This is a computer-generated document and does not require a signature.</td>
                <td align="right">Generated on {{ now()->format('M d, Y') }}</td>
            </tr>
        </table>
    </div>
</body>
</html>
