@extends('admin.layouts.app')

@section('title')
ঋণ যুক্ত করুন
@endsection


@section('content')

@php
$latestSerial = \App\Models\Loan::max('serial');
//$nextSerial = $latestSerial ? $latestSerial + 1 : 1;
@endphp

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ঋণ যুক্ত করুন</h3>
                        @can('view loan')
                        <a href="{{ route('admin.loans.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.loans.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card-body">


                            <div class="row">
                                {{--<div class="form-group col-md-4">
                                    <label for="serial">ঋণ নম্বর <span class="text-danger">*</span></label>
                                    <input readonly type="text" name="serial"
                                        class="form-control @error('serial') is-invalid @enderror"
                                        id="serial"
                                        value="{{ old('serial', $nextSerial) }}">
                                    @error('serial')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>--}}
                                
                                <div class="form-group col-md-6">
                                    <label for="group_id">সদস্য গ্রুপ <span class="text-danger">*</span></label>
                                    <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="সদস্য গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                        @foreach($groups as $group)
                                        <option value="{{$group->id}}">{{$group->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('group_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                               


                                <div class="form-group col-md-6">
                                    <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="select2 @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                        @foreach($members as $member)
                                        <option value="{{$member->id}}">{{$member->name}}</option>
                                        @endforeach
                                    </select>
                                    @error('member_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="loan_date">লোনের তারিখ <span class="text-danger">*</span></label>
                                    <input value="{{ old('loan_date') }}" required type="date" name="loan_date" class="form-control @error('loan_date') is-invalid @enderror" id="loan_date">
                                    @error('loan_date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                </div>


                                <div class="form-group col-md-6">
                                    <label for="loan_day">লোনের দিন <span class="text-danger">*</span></label>

                                    <select name="loan_day" id="loan_day" class="select2 @error('loan_day') is-invalid @enderror" style="width: 100%;">
                                        <option value="Sunday">Sunday</option>
                                        <option value="Monday">Monday</option>
                                        <option value="Tuesday">Tuesday</option>
                                        <option value="Wednesday">Wednesday</option>
                                        <option value="Thursday">Thursday</option>
                                        <option value="Friday">Friday</option>
                                        <option value="Saturday">Saturday</option>
                                    </select>
                                    @error('loan_day')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                </div>


                                <div class="form-group col-md-6">
                                    <label for="loan_limit_id">ঋণের সীমা <span class="text-danger">*</span></label>
                                    <select name="loan_limit_id" id="loan_limit_id" class="form-control @error('loan_limit_id') is-invalid @enderror" data-placeholder="সীমা নির্বাচন করুন" style="width: 100%;">
                                        @foreach($loan_limits as $item)
                                        <option value="{{$item->id}}">{{$item->limit}}</option>
                                        @endforeach
                                    </select>
                                    @error('loan_limit_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="percentage_id">শতকরা হার <span class="text-danger">*</span></label>
                                    <select name="percentage_id" id="percentage_id" class="form-control @error('percentage_id') is-invalid @enderror" data-placeholder="শতকরা হার নির্বাচন করুন" style="width: 100%;">
                                        @foreach($percentage as $item)
                                        <option value="{{$item->id}}">{{$item->weekly}}</option>
                                        @endforeach
                                    </select>
                                    @error('percentage_id')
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

                        <!-- /.card-body -->
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-info"><i class="fa fa-save"></i> সেভ করুন</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </div>



    </div>

    </div>
</section>

@section('script')
<script>
    var percentages = @json($percentage); // Contains id and amount (percentage)
    var loanLimits = @json($loan_limits); // Contains id and limit (number of installments)

    function calculateInstallment() {
        let amount = parseFloat($('#amount').val());
        let percentageId = $('#percentage_id').val();
        let loanLimitId = $('#loan_limit_id').val();

        let percentage = percentages.find(p => p.id == percentageId);
        let loanLimit = loanLimits.find(l => l.id == loanLimitId);

        if (amount && percentage && loanLimit) {
            let profit = (amount * percentage.amount) / 100;
            let total = amount + profit;
            let perInstallment = total / loanLimit.limit;

            $('#total_amount').html(`
                মূল টাকা: <strong>${amount.toFixed(2)}</strong><br>
                লাভ (${percentage.amount}%): <strong>${profit.toFixed(2)}</strong><br>
                সর্বমোট: <strong>${total.toFixed(2)}</strong><br>
                প্রতি কিস্তি (${loanLimit.limit} ভাগে): <strong>${perInstallment.toFixed(2)}</strong>
            `);
        } else {
            $('#total_amount').html('');
        }
    }

    $('#amount, #percentage_id, #loan_limit_id').on('input change', calculateInstallment);
</script>



@endsection


@endsection