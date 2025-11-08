@extends('admin.layouts.app')

@section('title') অটো প্রসেস ডিপিএস @endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="card card-cyan">
            <div class="card-header">
                <h3 class="card-title">অটো প্রসেস ডিপিএস - আজ: {{ now()->format('d-m-Y') }}</h3>
            </div>

           @include('admin.layouts.validation')
            <div class="card-body">
                <table class="table table-bordered mt-3" id="dps-table">
                    <thead class="table-dark text-center">
                        <tr>
                            <th>সদস্য</th>
                            <th>মোট কিস্তি</th>
                            <th>সঞ্চয়</th>
                            <th>তারিখ</th>
                            <th>প্রতি কিস্তি</th>
                            <th>সঞ্চয় (ইনপুট)</th>
                            <th>অ্যাকশন</th>
                        </tr>
                    </thead>
                    <tbody class="text-center">
                        @forelse($dps as $item)
                        @php
                            $totalInstallments = $item->percentage->percentage ?? 0;
                            $paidInstallments = $item->dpsReceive->count();
                            $remainingInstallments = $totalInstallments - $paidInstallments;

                            $totalSavings = $item->dpsReceive->sum('savings_amount');
                            $totalWithdraws = $item->withdraws->sum('amount');
                            $savingsBalance = $totalSavings - $totalWithdraws;

                            $percentage = $item->percentage->percentage ?? 0;
                            $totalDpsAmount = $item->amount + ($item->amount * $percentage / 100);
                            $installmentAmount = $item->amount / ($item->percentage->type * 12);
                        @endphp
                          <form action="{{ route('admin.auto.dps.receive') }}" method="POST">
                            @csrf
                            <tr>
                                <td>{{ $item->member->name ?? 'N/A' }}</td>
                                <td>
                                    {{ $paidInstallments }} / {{ $totalInstallments }}
                                    <br>
                                    <small class="text-muted">বাকি: {{ $remainingInstallments }}</small>
                                </td>
                                <td>
                                    {{ number_format($totalSavings) }} - {{ number_format($totalWithdraws) }} =
                                    <strong>{{ number_format($savingsBalance) }}</strong>
                                </td>
                                <td>
                                    {{ \Carbon\Carbon::parse($item->dps_date)->format('d-m-Y') }}
                                </td>
                                <td>
                                    <input type="text" name="amount" value="{{ number_format($installmentAmount, 2,'.', '') }}" class="form-control" style="width: 90px;" readonly>
                                </td>
                                <td>
                                    <input type="text" name="savings_amount" value="0" class="form-control" style="width: 90px;">
                                </td>
                                <td>
                                    <input type="hidden" name="dps_id" value="{{ $item->id }}">
                                    <input type="hidden" name="member_id" value="{{ $item->member_id }}">
                                    <input type="hidden" name="signature" value="{{ auth()->guard('admin')->user()->name }}">
                                    <input type="hidden" name="date" value="{{ now()->toDateString() }}">
                                    <button type="submit" class="btn btn-success btn-sm">Save</button>
                                </td>
                            </tr>
                        </form>
                        @empty
                        <tr>
                            <td colspan="7" class="text-danger text-center">আজকের জন্য কোনো ডিপিএস কিস্তি বাকি নেই।</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
