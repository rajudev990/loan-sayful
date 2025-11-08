@extends('admin.layouts.app')

@section('title') রিপোর্টস @endsection

@section('content')
<div class="container-fluid">
    <div class="card">
        <div class="card-header">
            <h4>Reports</h4>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.reports.index') }}" class="row g-3">
                <div class="col-md-3">
                    <select name="report_type" class="form-control select2" required>
                        <option value="">Select Report</option>
                        <option value="loan" {{ $reportType=='loan' ? 'selected' : '' }}>Loan</option>
                        <option value="dps" {{ $reportType=='dps' ? 'selected' : '' }}>DPS</option>
                        <option value="expense" {{ $reportType=='expense' ? 'selected' : '' }}>Expense</option>
                        <option value="salary" {{ $reportType=='salary' ? 'selected' : '' }}>Employee Salary</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="form-control">
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <button type="button" class="btn btn-success" onclick="printDiv('reportTable')">Print</button>
                </div>
            </form>

            <hr>

            <div id="reportTable">

                {{-- Loan Report --}}
                @if($reportType == 'loan')
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ক্রমিক</th>
                            <th>সদস্যের নাম</th>
                            <th>লোনের পরিমাণ</th>
                            <th>মোট আদায়</th>
                            <th>বাকি টাকা</th>
                            <th>সঞ্চয়</th>
                            <th>উত্তোলন</th>
                            <th>অবশিষ্ট সঞ্চয়</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $grandReceived = 0;
                        $grandProfit = 0;
                        $grandSavings = 0;
                        $grandWithdraw = 0;
                        $grandSavingProfit = 0;
                        @endphp
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->member->name }}</td>
                            <td>{{ number_format($item->amount, 2) }} ({{ $item->percentage}})% = {{ number_format($item->payable,2) }}</td>
                            <td>{{ number_format($item->received_amount, 2) }}</td>
                            <td>{{ number_format($item->profit, 2) }}</td>
                            <td>{{ number_format($item->savings, 2) }}</td>
                            <td>{{ number_format($item->withdraw, 2) }}</td>
                            <td>{{ number_format($item->saving_profit, 2) }}</td>
                        </tr>
                        @php
                        $grandReceived += $item->received_amount;
                        $grandProfit += $item->profit;
                        $grandSavings += $item->savings;
                        $grandWithdraw += $item->withdraw;
                        $grandSavingProfit += $item->saving_profit;
                        @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">মোট</th>
                            <th>{{ number_format($grandReceived, 2) }}</th>
                            <th>{{ number_format($grandProfit, 2) }}</th>
                            <th>{{ number_format($grandSavings, 2) }}</th>
                            <th>{{ number_format($grandWithdraw, 2) }}</th>
                            <th>{{ number_format($grandSavingProfit, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                @endif

                {{-- DPS Report --}}
                @if($reportType == 'dps')
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ক্রমিক</th>
                            <th>সদস্যের নাম</th>
                            <th>ডিপিএস মূল পরিমাণ</th>
                            <th>মোট আদায়</th>
                            <th>বাকি টাকা</th>
                            <th>সঞ্চয়</th>
                            <th>উত্তোলন</th>
                            <th>অবশিষ্ট সঞ্চয়</th>
                            <th>ডিপিএস ক্লোজ</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                        $grandReceived = 0;
                        $grandProfit = 0;
                        $grandSavings = 0;
                        $grandWithdraw = 0;
                        $grandSavingProfit = 0;
                        $grandClose = 0;
                        @endphp
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->member->name }}</td>
                            <td>{{ number_format($item->amount, 2) }}</td>
                            <td>{{ number_format($item->received_amount, 2) }}</td>
                            <td>{{ number_format($item->profit, 2) }}</td>
                            <td>{{ number_format($item->savings, 2) }}</td>
                            <td>{{ number_format($item->withdraw, 2) }}</td>
                            <td>{{ number_format($item->saving_profit, 2) }}</td>
                            <td>{{ number_format($item->close_amount, 2) }}</td>
                        </tr>
                        @php
                        $grandReceived += $item->received_amount;
                        $grandProfit += $item->profit;
                        $grandSavings += $item->savings;
                        $grandWithdraw += $item->withdraw;
                        $grandSavingProfit += $item->saving_profit;
                        $grandClose += $item->close_amount;
                        @endphp
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">মোট</th>
                            <th>{{ number_format($grandReceived, 2) }}</th>
                            <th>{{ number_format($grandProfit, 2) }}</th>
                            <th>{{ number_format($grandSavings, 2) }}</th>
                            <th>{{ number_format($grandWithdraw, 2) }}</th>
                            <th>{{ number_format($grandSavingProfit, 2) }}</th>
                            <th>{{ number_format($grandClose, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                @endif


                {{-- Expense Report --}}
                @if($reportType == 'expense')
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ক্রমিক</th>
                            <th>কারণ</th>
                            <th>তারিখ</th>
                            <th>পরিমাণ</th>
                            <th>তৈরি করেছেন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->reason }}</td>
                            <td>{{ date('d-m-Y', strtotime($item->date)) }}</td>
                            <td>{{ number_format($item->amount, 2) }}</td>
                            <td>{{ $item->created }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">মোট</th>
                            <th colspan="2">{{ number_format($total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                @endif

                {{-- Salary Report --}}
                @if($reportType == 'salary')
                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>ক্রমিক</th>
                            <th>স্টাফ নাম</th>
                            <th>তারিখ</th>
                            <th>পরিমাণ</th>
                            <th>তৈরি করেছেন</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $item->staff->name }}</td>
                            <td>{{ \Carbon\Carbon::parse($item->date)->format('d F Y') }}</td>
                            <td>{{ number_format($item->amount, 2) }}</td>
                            <td>{{ $item->created }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3">মোট</th>
                            <th colspan="2">{{ number_format($total, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
                @endif

            </div>
        </div>
    </div>
</div>

<script>
    function printDiv(divId) {
        let printContents = document.getElementById(divId).innerHTML;
        let originalContents = document.body.innerHTML;
        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
@endsection