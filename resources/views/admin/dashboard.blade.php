@extends('admin.layouts.app')

@section('title')
Dashboard
@endsection


@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Dashboard</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Dashboard</li>
                </ol>
            </div>
        </div>
    </div>
</div>


@php
    $investment = \App\Models\Investment::sum('amount');
    $expense = \App\Models\Expense::sum('amount');
    $employeeSalary = \App\Models\EmployeSalary::sum('amount');
    // Dps
    $dpsInvestment = \App\Models\Dps::sum('amount');
    $dpsReceived = \App\Models\DpsReceive::sum('amount');
    $dpsSavingsReceived = \App\Models\DpsReceive::sum('savings_amount');
    $dpsWithdrawals = \App\Models\DpsWithdrawal::sum('amount');
    $dpsClose = \App\Models\DpsClose::sum('amount');
    $dps = ($dpsReceived - $dpsClose) + ($dpsSavingsReceived - $dpsWithdrawals);

    // Loan
    $loanGiven = \App\Models\Loan::sum('amount');
    $loanReceived = \App\Models\LoanReceive::sum('amount');
    $loanSavingsReceived = \App\Models\LoanReceive::sum('savings_amount');
    $loanSavingsWithdrawal = \App\Models\LoanSavingsWithdrawal::sum('amount');
    $loan = ($loanGiven - $loanReceived ) + ($loanSavingsReceived - $loanSavingsWithdrawal);

    // Total Calculation
    $totalInvestment = $investment + $loanReceived + $dpsReceived + $loanSavingsReceived + $dpsSavingsReceived;
    $totalExpense = $expense + $employeeSalary + $loanGiven + $loanSavingsWithdrawal + $dpsWithdrawals;
    $netBalance = $totalInvestment - $totalExpense;
    $net = $investment - ($dps + $loan);
    $coast = $expense + $employeeSalary;
    $balance = $net - $coast;
@endphp

<section class="content">
    <div class="container-fluid">

        <div class="row">

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ number_format($loanGiven, 2) }} TK</h3>
                        <p>Total Loan</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($loanReceived, 2) }} TK</h3>
                        <p>Loan Received</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ number_format($loanSavingsReceived, 2) }} TK</h3>
                        <p>Loan Savings Received</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ number_format($loanSavingsWithdrawal, 2) }} TK</h3>
                        <p>Savings Withdraw</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ number_format($dpsReceived, 2) }} TK</h3>
                        <p>DPS Received</p>
                    </div>
                </div>
            </div>



            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ number_format($dpsSavingsReceived, 2) }} TK</h3>
                        <p>DPS Savings Received</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3>{{ number_format($dpsWithdrawals, 2) }} TK</h3>
                        <p>Dps Savings Withdraw</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-dark">
                    <div class="inner">
                        <h3>{{ number_format($dpsClose, 2) }} TK</h3>
                        <p>Dps Close</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3>{{ number_format($expense, 2) }} TK</h3>
                        <p>Expenses</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-primary">
                    <div class="inner">
                        <h3>{{ number_format($employeeSalary, 2) }} TK</h3>
                        <p>Employee Salary</p>
                    </div>
                </div>
            </div>

            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-secondary">
                    <div class="inner">
                        <h3>{{ number_format($investment, 2) }} TK</h3>
                        <p>Investment</p>
                    </div>
                </div>
            </div>


            <div class="col-lg-3 col-6">
                <!-- small box -->
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3>{{ number_format($balance, 2) }} TK</h3>
                        <p>Net Balance</p>
                    </div>
                </div>
            </div>

           
        </div>
        
    </div>
</section>

@section('script')
@endsection


@endsection