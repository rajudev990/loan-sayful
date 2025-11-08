@extends('admin.layouts.app')

@section('title')
ব্যয়ের তালিকা
@endsection

@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-lg-12">
                <!-- Filter Form -->
                <form method="GET" action="{{ route('admin.expenses-reports.index') }}" class="mb-3">
                    <div class="row">
                        <div class="col-md-4">
                            <label>শুরুর তারিখ</label>
                            <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                        </div>
                        <div class="col-md-4">
                            <label>শেষ তারিখ</label>
                            <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                        </div>
                        <!-- <div class="col-md-3">
                            <label>তৈরি করেছেন</label>
                            <input type="text" name="created" class="form-control" placeholder="তৈরি করেছেন" value="{{ request('created') }}">
                        </div> -->
                        <div class="col-md-4">
                            <label>&nbsp;</label><br>
                            <button type="submit" class="btn btn-primary">ফিল্টার করুন</button>
                            <a href="{{ route('admin.expenses-reports.index') }}" class="btn btn-secondary">রিসেট</a>
                            <!-- <a href="{{ route('admin.expenses-reports.pdf', request()->all()) }}" class="btn btn-danger">PDF</a> -->
                        </div>
                    </div>
                </form>
            </div>


            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ব্যয়ের তালিকা</h3>
                    </div>

                    <div class="card-body">

                        <!-- Print Button -->
                        <div class="mb-3 text-end">
                            <button onclick="printReport()" class="btn btn-sm btn-info">
                                <i class="fa fa-print"></i> Print Report
                            </button>
                        </div>

                        <div id="printArea">
                            <table id="example1" class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th>ক্রমিক</th>
                                        <th>তারিখ</th>
                                        <th>কারণ</th>
                                        <th>পরিমাণ (টাকা)</th>
                                        <th>তৈরি করেছেন</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($expenses as $key => $expense)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ date('d-m-Y', strtotime($expense->date)) }}</td>
                                        <td>{{ $expense->reason }}</td>
                                        <td>{{ number_format($expense->amount, 2) }} ৳</td>
                                        <td>{{ $expense->created }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3">মোট</th>
                                        <th colspan="2">
                                            {{ number_format($expenses->sum('amount'), 2) }} ৳
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection

@section('script')
<script>
    function printReport() {
        var printContents = document.getElementById("printArea").innerHTML;
        var originalContents = document.body.innerHTML;

        document.body.innerHTML = printContents;
        window.print();
        document.body.innerHTML = originalContents;
    }
</script>
@endsection