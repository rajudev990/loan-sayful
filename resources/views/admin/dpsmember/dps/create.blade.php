@extends('admin.layouts.app')

@section('title')
ডিপিএস সদস্য যোগ করুন
@endsection

@php
$latestSerial = \App\Models\Dps::max('serial');
//$nextSerial = $latestSerial ? $latestSerial + 1 : 1;
@endphp

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস যুক্ত করুন</h3>
                        @can('view dps')
                        <a href="{{ route('admin.dps.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        @endcan
                    </div>
                    @include('admin.layouts.validation')
                    <form id="quickForm" action="{{ route('admin.dps.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="card-body">
                            <div class="row">

                                 {{--<input type="hidden" name="serial"
                                        class="form-control @error('serial') is-invalid @enderror"
                                        id="serial"
                                        value="{{ old('serial', $nextSerial) }}"> --}}

                                <div class="form-group col-md-6">
                                    <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="select2 form-control @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                        @foreach($members as $member)
                                        <option value="{{$member->id}}">{{$member->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('member_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="dps_type_id">ঋণের সীমা <span class="text-danger">*</span></label>
                                    <select id="dps_type_id" name="dps_type_id" class="select2 form-control @error('dps_type_id') is-invalid @enderror" data-placeholder="নির্বাচন করুন" style="width: 100%;">
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach($percentage as $item)
                                        <option value="{{$item->id}}">{{$item->type}} বছর</option>
                                        @endforeach
                                    </select>
                                    @error('dps_type_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="percentage_id">শতকরা হার <span class="text-danger">*</span></label>
                                    <select id="percentage_id" class="form-control @error('percentage_id') is-invalid @enderror" data-placeholder="শতকরা হার নির্বাচন করুন" style="width: 100%;">
                                    </select>
                                    @error('percentage_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="dps_date">ডিপিএস তারিখ <span class="text-danger">*</span></label>
                                    <input value="{{ old('dps_date') }}" required type="date" name="dps_date" class="form-control @error('dps_date') is-invalid @enderror" id="dps_date" placeholder="50000">
                                    @error('dps_date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="amount">পরিমাণ <span class="text-danger">*</span></label>
                                    <input value="{{ old('amount') }}" required type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="50000">
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                    <p id="total_amount" class="mt-2 text-success font-weight-bold"></p>
                                </div>

                                

                                <div class="form-group col-md-6">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-info"><i class="fa fa-save"></i> সেভ করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection

@section('script')
<script>
    $(document).ready(function () {
        $('.select2').select2();
        // ঋণের সীমা নির্বাচন করলে শতকরা হার আনুন
        $('#dps_type_id').on('select2:select change', function () {
            let loanLimitId = $(this).val();
            if (loanLimitId) {
                $.ajax({
                    url: '/admin/get-percentages/' + loanLimitId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#percentage_id').empty().append('<option value="">শতকরা হার নির্বাচন করুন</option>');
                        $.each(data, function (key, value) {
                            $('#percentage_id').append('<option value="' + value.id + '">' + value.percentage + '%</option>');
                        });
                    }
                });
            } else {
                $('#percentage_id').empty().append('<option value="">শতকরা হার নির্বাচন করুন</option>');
            }
        });
    });
</script>

<script>
    $(document).ready(function () {
        $('.select2').select2();

        // Backend থেকে পাওয়া ডেটা: dps_type_id এর সাথে percentage ও type (year)
        const dpsTypes = @json($percentage); // id, percentage, type

        function calculateInstallment() {
            let amount = parseFloat($('#amount').val());
            let percentageId = $('#percentage_id').val();
            let dpsTypeId = $('#dps_type_id').val();

            let percentageObj = dpsTypes.find(item => item.id == percentageId);
            let dpsTypeObj = dpsTypes.find(item => item.id == dpsTypeId);

            if (amount && percentageObj && dpsTypeObj) {
                let profit = (amount * percentageObj.percentage) / 100;
                // let total = amount + profit;

                let totalMonths = dpsTypeObj.type * 12; // বছর x ১২ মাস
                let perInstallment = amount / totalMonths;

                $('#total_amount').html(`
                    মূল টাকা: <strong>${amount.toFixed(2)}</strong><br>
                    লাভ (${percentageObj.percentage}%): <strong>${profit.toFixed(2)}</strong><br>
                    মোট মাস (${dpsTypeObj.type} বছর): <strong>${totalMonths} মাস</strong><br>
                    প্রতি কিস্তি: <strong>${perInstallment.toFixed(2)}</strong>
                `);
            } else {
                $('#total_amount').html('');
            }
        }

        // onchange/input trigger
        $('#amount, #percentage_id, #dps_type_id').on('input change', calculateInstallment);

        // শতকরা হার লোড করুন dps_type_id থেকে
        $('#dps_type_id').on('select2:select change', function () {
            let selectedId = $(this).val();
            if (selectedId) {
                $.ajax({
                    url: '/admin/get-percentages/' + selectedId,
                    type: 'GET',
                    dataType: 'json',
                    success: function (data) {
                        $('#percentage_id').empty().append('<option value="">শতকরা হার নির্বাচন করুন</option>');
                        $.each(data, function (key, value) {
                            $('#percentage_id').append('<option value="' + value.id + '">' + value.percentage + '%</option>');
                        });

                        calculateInstallment();
                    }
                });
            } else {
                $('#percentage_id').empty().append('<option value="">শতকরা হার নির্বাচন করুন</option>');
                $('#total_amount').html('');
            }
        });
    });
</script>


@endsection
