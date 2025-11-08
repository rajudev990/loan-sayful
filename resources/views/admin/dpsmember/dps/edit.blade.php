@extends('admin.layouts.app')

@section('title')
ডিপিএস সদস্য আপডেট করুন
@endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস আপডেট করুন ( {{$dps->serial }} )</h3>
                        @can('view dps')
                        <a href="{{ route('admin.dps.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"></i> পূর্বে ফিরে যান</a>
                        @endcan
                    </div>

                    <form action="{{ route('admin.dps.update', $dps->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="card-body">
                            <div class="row">
                                <input type="hidden" name="serial" class="form-control" value="{{ old('serial', $dps->serial) }}">

                                <div class="form-group col-md-6">
                                    <label for="member_id">সদস্যের নাম</label>
                                    <select name="member_id" id="member_id" class="select2 form-control">
                                        @foreach($members as $member)
                                            <option value="{{ $member->id }}" {{ $dps->member_id == $member->id ? 'selected' : '' }}>{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="dps_type_id">ঋণের সীমা</label>
                                    <select id="dps_type_id" name="dps_type_id" class="select2 form-control">
                                        <option value="">নির্বাচন করুন</option>
                                        @foreach($percentage as $item)
                                            <option value="{{ $item->id }}" {{ $dps->dps_type_id == $item->id ? 'selected' : '' }}>{{ $item->type }} বছর</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="percentage_id">শতকরা হার</label>
                                    <select id="percentage_id" class="form-control">
                                        <option value="">শতকরা হার নির্বাচন করুন</option>
                                        @foreach($allPercentages as $item)
                                            <option value="{{ $item->id }}" {{ $dps->dps_type_id == $item->id ? 'selected' : '' }}>{{ $item->percentage }}%</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="dps_date">ডিপিএস তারিখ <span class="text-danger">*</span></label>
                                    <input value="{{ $dps->dps_date }}" required type="date" name="dps_date" class="form-control @error('dps_date') is-invalid @enderror" id="dps_date">
                                    @error('dps_date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="amount">পরিমাণ</label>
                                    <input type="number" name="amount" id="amount" class="form-control" value="{{ old('amount', $dps->amount) }}">
                                    <p id="total_amount" class="mt-2 text-success font-weight-bold"></p>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="status">স্ট্যাটাস</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ $dps->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $dps->status == 0 ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="card-footer text-right">
                            <button type="submit" class="btn btn-info"><i class="fa fa-edit"></i> আপডেট করুন</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

@section('script')
<script>
    $(document).ready(function () {
        $('.select2').select2();

        const dpsTypes = @json($percentage);

        function calculateInstallment() {
            let amount = parseFloat($('#amount').val());
            let percentageId = $('#percentage_id').val();
            let dpsTypeId = $('#dps_type_id').val();

            let percentageObj = dpsTypes.find(item => item.id == percentageId);
            let dpsTypeObj = dpsTypes.find(item => item.id == dpsTypeId);

            if (amount && percentageObj && dpsTypeObj) {
                let profit = (amount * percentageObj.percentage) / 100;
                let total = amount + profit;
                let totalMonths = dpsTypeObj.type * 12;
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

        $('#amount, #percentage_id, #dps_type_id').on('input change', calculateInstallment);

        $('#dps_type_id').on('change', function () {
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
            }
        });

         calculateInstallment();
    });
</script>
@endsection
@endsection

