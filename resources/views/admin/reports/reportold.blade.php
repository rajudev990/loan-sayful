@extends('admin.layouts.app')

@section('title') রিপোর্টস @endsection

@section('content')
<section class="content pt-4">
    <div class="row">
        {{-- Filter Form --}}
        <div class="col-lg-12">
            <div class="card-body">
                <form method="GET" action="{{ route('admin.reports.index') }}" class="mb-3">
                    <div class="row">
                        {{-- Days Filter --}}
                        <div class="col-md-3">
                            <select name="days" class="form-control">
                                <option value="">-- Select Date --</option>
                                <option value="7days" {{ request('days') == '7days' ? 'selected' : '' }}>Last 7 Days</option>
                                <option value="14days" {{ request('days') == '14days' ? 'selected' : '' }}>Last 14 Days</option>
                                <option value="30days" {{ request('days') == '30days' ? 'selected' : '' }}>Last 30 Days</option>
                            </select>
                        </div>

                        {{-- Type Filter --}}
                        <div class="col-md-3">
                            <select name="type" class="form-control">
                                <option value="all" {{ request('type', 'all') == 'all' ? 'selected' : '' }}>All</option>
                                <option value="loan" {{ request('type') == 'loan' ? 'selected' : '' }}>Loan</option>
                                <option value="dps" {{ request('type') == 'dps' ? 'selected' : '' }}>DPS</option>
                                <option value="expense" {{ request('type') == 'expense' ? 'selected' : '' }}>Expenses</option>
                            </select>
                        </div>

                        {{-- Start Date --}}
                        <div class="col-md-3">
                            <input type="date" name="start_date" class="form-control"
                                value="{{ request('start_date') }}">
                        </div>

                        {{-- End Date --}}
                        <div class="col-md-2">
                            <input type="date" name="end_date" class="form-control"
                                value="{{ request('end_date') }}">
                        </div>

                        {{-- Submit --}}
                        <div class="col-md-1">
                            <button type="submit" class="btn btn-primary w-100">Filter</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        {{-- Loan Report --}}
        @if($type == 'all' || $type == 'loan')
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-success text-white">
                    <h5 class="mb-0">Loan Report</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr><th>Total Loan</th><td>{{ number_format($totalLoan, 2) }}</td></tr>
                        <tr><th>Total Receive Loan</th><td>{{ number_format($totalReceiveLoan, 2) }}</td></tr>
                        <tr><th>Total Savings</th><td>{{ number_format($totalLoanSavings, 2) }}</td></tr>
                        <tr><th>Total Withdraw Savings</th><td>{{ number_format($totalLoanWithdrawSavings, 2) }}</td></tr>
                        <tr class="table-info"><th>Net Loan Profit</th><td><strong>{{ number_format($netLoanProfit, 2) }}</strong></td></tr>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- DPS Report --}}
        @if($type == 'all' || $type == 'dps')
        <div class="col-lg-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">DPS Report</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr><th>Total DPS</th><td>{{ number_format($totalDps, 2) }}</td></tr>
                        <tr><th>Total Receive DPS</th><td>{{ number_format($totalReceiveDps, 2) }}</td></tr>
                        <tr><th>Total Withdraw DPS</th><td>{{ number_format($dpsClose, 2) }}</td></tr>
                        <tr><th>Total Savings</th><td>{{ number_format($totalDpsSavings, 2) }}</td></tr>
                        <tr><th>Total Withdraw Savings</th><td>{{ number_format($totalDpsWithdrawSavings, 2) }}</td></tr>
                        <tr class="table-info"><th>Net DPS Profit</th><td><strong>{{ number_format($netDpsProfit, 2) }}</strong></td></tr>
                    </table>
                </div>
            </div>
        </div>
        @endif

        {{-- Global Report --}}
        @if($type == 'all' || $type == 'expense')
        <div class="col-lg-12 mt-4">
            <div class="card">
                <div class="card-header bg-dark text-white">
                    <h5 class="mb-0">Business Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-bordered mb-0">
                        <tr><th>Total Invest</th><td>{{ number_format($totalInvest, 2) }}</td></tr>
                        <tr><th>Total DPS Profit</th><td>{{ number_format($netDpsProfit, 2) }}</td></tr>
                        <tr><th>Total Loan Profit</th><td>{{ number_format($netLoanProfit, 2) }}</td></tr>
                        <tr><th>Total Expense</th><td>{{ number_format($totalExpense, 2) }}</td></tr>
                        <tr class="table-success"><th>Net Profit</th><td><strong>{{ number_format($netProfit, 2) }}</strong></td></tr>
                    </table>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>


@endsection