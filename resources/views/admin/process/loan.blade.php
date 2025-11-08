@extends('admin.layouts.app')

@section('title') অটো প্রসেস লোন @endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="card card-cyan">
            <div class="card-header">
                <h3 class="card-title">অটো প্রসেস লোন - আজ: {{ ucfirst($today) }}</h3>
            </div>
            <div class="card-body">
                <table class="table table-bordered mt-3" id="loan-table">
                    <thead class="table-dark text-center">
                        <tr>
                            <!-- <th>সিরিয়াল</th> -->
                            <th>গ্রুপ</th>
                            <th>সদস্য</th>
                            <th>কিস্তির সংখ্যা</th>
                            <th>সঞ্চয়</th>
                            <th>লোনের পরিমাণ</th>
                            <th>লোন তারিখ</th>
                            <th>প্রতি কিস্তি</th>
                            <th>সঞ্চয়</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @foreach($loans as $loan)
                        @php
                        $totalInstallments = $loan->loanLimit->limit ?? 0;
                        $paidInstallments = $loan->loanReceive->count();
                        $remainingInstallments = $totalInstallments - $paidInstallments;

                        $totalSavings = $loan->loanReceive->sum('savings_amount');
                        $totalWithdraw = $loan->withdraws->sum('amount');
                        $savingsBalance = $totalSavings - $totalWithdraw;

                        $percentage = $loan->percentage->amount ?? 0;
                        $totalLoanAmount = $loan->amount + ($loan->amount * $percentage / 100);
                        $paidAmount = $loan->loanReceive->sum('amount');
                        $loanBalance = $totalLoanAmount - $paidAmount;

                        $installmentAmount = round($totalLoanAmount / $totalInstallments);
                        @endphp

                        <form action="{{ route('admin.auto.loan.receive') }}" method="POST">
                            @csrf
                            <tr>
                                <td>{{ $loan->group->name ?? 'N/A' }}</td>
                                <td>{{ $loan->member->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $paidInstallments }} / {{ $totalInstallments }}
                                    <br>
                                    <small class="text-muted">বাকি: {{ $remainingInstallments }}</small>
                                </td>
                                <td>
                                    {{ number_format($totalSavings) }} - {{ number_format($totalWithdraw) }} =
                                    <strong>{{ number_format($savingsBalance) }}</strong>
                                </td>
                                <td>
                                    {{ number_format($loan->amount) }} + {{ $percentage }}% =
                                    {{ number_format($totalLoanAmount) }}
                                    <br>
                                    <small>পরিশোধিত: {{ number_format($paidAmount) }}</small>
                                    <br>
                                    <small>বাকি: <strong>{{ number_format($loanBalance) }}</strong></small>
                                </td>
                                <td>{{ \Carbon\Carbon::parse($loan->loan_date)->format('d-m-Y') }}<br>{{ $loan->loan_day }}</td>
                                <td>
                                    <input type="text" name="amount" value="{{ $installmentAmount }}" class="form-control" style="width: 90px;" readonly>
                                </td>
                                <td>
                                    <input type="text" name="savings_amount" value="0" class="form-control" style="width: 90px;">
                                </td>
                                <td>
                                    <input type="hidden" name="loan_id" value="{{ $loan->id }}">
                                    <input type="hidden" name="member_id" value="{{ $loan->member_id }}">
                                    <input type="hidden" name="signature" value="{{ auth()->guard('admin')->user()->name }}">
                                    <input type="hidden" name="date" value="{{ now()->toDateString() }}">
                                    <button type="submit" class="btn btn-success btn-sm">Save</button>
                                </td>
                            </tr>
                        </form>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>
    </div>
</section>
@endsection