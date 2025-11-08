@extends('admin.layouts.app')

@section('title')
ডিপিএস উত্তোলন তালিকা
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস উত্তোলন তালিকা</h3>
                        @can('create dps-close')
                        <!-- <a href="{{ route('admin.dps-close.create') }}" class="btn btn-success float-right"><i class="fa fa-plus"> নতুন যোগ করুন</i></a> -->
                        @endcan

                    </div>

                    <!-- /.card-header -->

                    <div class="card-body">

                        <!-- <div class="row">
                            <div class="form-group col-md-6">
                                <label for="member_id">সদস্য নির্বাচন করুন</label>
                                <select id="member_id" class="form-control select2">
                                    <option value="">সদস্য নির্বাচন করুন</option>
                                    @foreach($members as $member)
                                    <option value="{{ $member->id }}">{{ $member->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="dps_id">ডিপিএস নির্বাচন করুন</label>
                                <select id="dps_id" class="form-control select2">
                                    <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                </select>
                            </div>

                            <div class="form-group col-md-12 text-right mt-2">
                                <button type="button" class="btn btn-info">অনুসন্ধান করুন</button>
                            </div>
                        </div> -->

                        <table id="example1" class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th>ক্রমিক</th>
                                    <th>নাম</th>
                                    <th>মোবাইল</th>
                                    <th>ছবি</th>
                                    <th>ডিপিএস টাকা</th>
                                    <th>আদায় টাকা</th>
                                    <th>অবশিষ্ট টাকা</th>
                                    <th>অ্যাকশন</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($data as $item)
                                @can('view dps-close')
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>
                                        {{$item->member->name}}
                                    </td>
                                    <td>
                                        {{$item->member->phone}}
                                    </td>
                                    <td>
                                        @if($item->member->image)
                                        <img src="{{Storage::url($item->member->image)}}" alt="" width="55" height="55">
                                        @else
                                        <img src="{{ asset('admin/dist/img/avatar5.png') }}" alt="" width="55" height="55">
                                        @endif
                                    </td>
                                    <td>
                                        {{ number_format(round(max(0, $item->amount)), 0) }} টাকা
                                    </td>
                                    <td>
                                        {{ number_format(round(max(0, $item->dpsReceive?->sum('amount'))), 0) }} টাকা
                                    </td>
                                    <td>
                                        {{ number_format(round(max(0, $item->amount - $item->dpsReceive?->sum('amount'))), 0) }} টাকা
                                    </td>

                                    <td class="text-center">
                                        @can('view dps-close')
                                        <a href="javascript:void(0)"
                                            data-id="{{ $item->id }}"
                                            class="btn btn-sm btn-secondary editDpsBtn"
                                            data-toggle="modal"
                                            data-target="#editDpsModal-{{ $item->id }}">
                                            <i class="fa fa-eye"></i>
                                        </a>
                                        @endcan
                                    </td>
                                </tr>
                                @endcan
                                @endforeach
                            </tbody>
                        </table>

                        @foreach($data as $item)
                        <!-- Edit Modal -->
                        <div class="modal fade" id="editDpsModal-{{ $item->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                            <div class="modal-dialog modal-lg" role="document">
                                <div class="modal-content">

                                    <div class="modal-header card-header">
                                        <h5 class="modal-title">{{ $item->member->name }} - {{ $item->member->phone }}</h5>
                                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                            <span aria-hidden="true" class="text-light">&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">
                                        <div class="table-responsive">
                                            <form onsubmit="return confirmWithdrawal(this)" action="{{ route('admin.dps-close.store') }}" method="POST">
                                                @csrf
                                                @method('POST')
                                                <table class="table table-bordered table-sm mb-0">
                                                    <tbody>
                                                        @php
                                                        $loanAmount = $item->amount;
                                                        $loanPaid = $item->dpsReceive?->sum('amount');
                                                        $savings = $item->dpsReceive?->sum('savings_amount');
                                                        $withdraws = $item->withdraws?->sum('amount');
                                                        $savingsBalance = $savings - $withdraws;
                                                        $profit = ($loanAmount * $item->percentage->percentage) / 100;
                                                        $total_due = $loanAmount - $loanPaid;
                                                        @endphp

                                                        <input value="{{ $item->member_id }}" type="hidden" name="member_id">
                                                        <input value="{{  $item->id }}" type="hidden" name="dps_id">
                                                        <input value="{{ number_format(round($loanAmount + $profit), 2, '.', '') }}" type="hidden" name="amount">



                                                        <tr>
                                                            <th class="px-2">পরিমান</th>
                                                            <td>{{ number_format($loanAmount) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="px-2">লাভ ({{ $item->percentage?->percentage }}%)</th>
                                                            <td>{{ number_format($profit) }} টাকা</td>
                                                        </tr>

                                                        <tr>
                                                            <th class="px-2">সীমা</th>
                                                            <td>{{ $item->percentage->type }} বছর = {{ $item->percentage->type * 12 }} মাস</td>
                                                        </tr>

                                                        <tr>
                                                            <th class="px-2">ডিপিএস তারিখ</th>
                                                            <td>{{ \Carbon\Carbon::parse($item->dps_date)->format('d-m-Y') }}</td>
                                                        </tr>

                                                        <tr>
                                                            <th class="px-2">গ্রহণ</th>
                                                            <td>{{ number_format($loanPaid) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="px-2" class="text-success">বাকি</th>
                                                            <td class="text-success">{{ number_format($total_due) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="px-2">সঞ্চয়</th>
                                                            <td>{{ number_format($savings) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="px-2">উত্তোলন</th>
                                                            <td>{{ number_format($withdraws) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-success px-2">সঞ্চয় ব্যালেন্স</th>
                                                            <td class="text-success">{{ number_format($savingsBalance) }} টাকা</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-success px-2">উত্তোলনের পরিমাণ</th>
                                                            <td class="text-success">{{ number_format(round($loanAmount + $profit), 2, '.', '') }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th class="text-info px-2">ডিপিএস উত্তোলন করতে উত্তোলন বাটনে ক্লিক করুন</th>
                                                            <td>
                                                                <button type="submit" class="btn btn-info btn-sm">উত্তোলন করুন</button>
                                                            </td>
                                                        </tr>



                                                    </tbody>
                                                </table>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        </div>
                        @endforeach



                    </div>
                    <!-- /.card-body -->
                </div>
            </div>
        </div>
    </div>
</section>


<script>
function confirmWithdrawal(form) {
    // confirm alert দেখানো
    if(confirm("আপনি কি নিশ্চিতভাবে উত্তোলন করতে চান?")) {
        return true; // OK দিলে form submit হবে
    } else {
        return false; // Cancel দিলে submit হবে না
    }
}
</script>
@endsection