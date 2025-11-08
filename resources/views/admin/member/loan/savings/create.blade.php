@extends('admin.layouts.app')

@section('title')
সঞ্চয় উত্তোলন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">সঞ্চয় উত্তোলন</h3>
                        @can('create loan-savings')
                        <a href="{{ route('admin.loan-savings-withdrawal.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        @endcan

                    </div>

                    @if ($errors->any())
                    <div class="alert alert-warning alert-dismissible fade show mt-2" role="alert">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>

                    @endif


                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.loan-savings-withdrawal.store') }}" method="POST">
                        @csrf
                        @method('post')
                        <input type="hidden" value="{{auth()->guard('admin')->user()->name}}" name="signature">
                        <div class="card-body">

                            <div class="row">

                                <div class="form-group col-md-4">
                                    <label for="group_id">গ্রুপ নাম <span class="text-danger">*</span></label>
                                    <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                        <option value="">গ্রুপ নির্বাচন করুন</option>
                                        @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('group_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>


                                <div class="form-group col-lg-4">
                                    <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="select2 @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                        <!-- <option value="">সদস্য নির্বাচন করুন</option>
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach -->
                                    </select>
                                    @error('member_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
                                <div class="form-group col-lg-4">
                                    <label for="member_loan">সদস্যের লোন সংখ্যা <span class="text-danger">*</span></label>
                                    <select name="member_loan" id="member_loan" class="select2 @error('member_loan') is-invalid @enderror" style="width: 100%;">
                                        <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                    </select>
                                    @error('member_loan') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-lg-4">
                                    <label for="loan">মোট ঋণের পরিমাণ <span class="text-danger">*</span></label>
                                    <input type="text" name="loan" id="loan" class="form-control @error('loan') is-invalid @enderror" required>
                                    @error('loan') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-lg-4">
                                    <label for="total_savings">মোট সঞ্চয় <span class="text-danger">*</span></label>
                                    <input type="text" name="total_savings" id="total_savings" class="form-control @error('total_savings') is-invalid @enderror" required>
                                    @error('total_savings') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-lg-4">
                                    <label for="widthrawal_amount">উত্তোলনকৃত পরিমাণ <span class="text-danger">*</span></label>
                                    <input type="text" name="amount" id="widthrawal_amount" class="form-control @error('widthrawal_amount') is-invalid @enderror" required>
                                    @error('widthrawal_amount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-lg-4">
                                    <label for="date">তারিখ নির্বাচন করুন <span class="text-danger">*</span></label>
                                    <input type="date" value="{{ old('date', date('Y-m-d')) }}" name="date" id="date" class="form-control @error('date') is-invalid @enderror" required>
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-lg-2">
                                    <div class="align-items-center mt-4 pt-2">
                                        <button type="submit" class="btn btn-primary btn-sm">উত্তোলন করুন</button>
                                    </div>
                                </div>

                            </div>

                             <div class="row">
                                <div class="col-lg-5">
                                    <p id="total_result"></p>
                                </div>
                            </div>



                        </div>
                    </form>
                    <!-- /.card-body -->
                </div>

            </div>



        </div>

    </div>
</section>

@section('script')
<script>
    $(document).ready(function() {


        $('#group_id').change(function() {
        let groupId = $(this).val();
        if (groupId) {
            $.ajax({
                url: `{{ url('/admin/group') }}/${groupId}/loan-members`,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">সদস্য নির্বাচন করুন</option>';
                    res.forEach(function(item) {
                        options += `<option value="${item.member_id}">${item.member_name}</option>`;
                    });
                    $('#member_id').html(options).trigger('change');
                    $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
                    $('#loan').html('');
                    $('#total_savings').val('');
                    $('#widthrawal_amount').val('');
                },
                error: function() {
                    $('#member_id').html('<option value="">সদস্য পাওয়া যায়নি</option>');
                }
            });
        } else {
            $('#member_id').html('<option value="">গ্রুপ নির্বাচন করুন</option>');
            $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
            $('#loan').html('');
            $('#total_savings').val('');
            $('#widthrawal_amount').val('');
        }
    });



        // যখন সদস্য নির্বাচন হবে, তখন loan লোড হবে
        $('#member_id').on('change', function() {
            let memberId = $(this).val();

            if (memberId) {
                $.ajax({
                    url: '/admin/member-loans/' + memberId,
                    type: 'GET',
                    success: function(data) {
                        $('#member_loan').empty().append('<option value="">ঋণ নির্বাচন করুন</option>');
                        $.each(data, function(key, value) {
                            $('#member_loan').append('<option value="' + value.id + '">' + value.serial + '</option>');
                        });
                    }
                });
            }
        });

        // যখন loan নির্বাচন হবে তখন loan summary আসবে
        $('#member_loan').on('change', function() {
            let loanId = $(this).val();

            if (loanId) {
                $.ajax({
                    url: '/admin/loan-summary/' + loanId,
                    type: 'GET',
                    success: function(response) {
                        $('input[name="loan"]').val(response.loan);
                        $('input[name="total_savings"]').val(response.available_savings); // 🟢 show available savings

                        if ($('#total_result').length) {
                            $('#total_result').html(
                                `<b>মোট ঋণ:</b> ${response.loan} টাকা<br>
                                <b>লাভের হার:</b> ${response.percentage}<br>
                                <b>লাভের পরিমাণ:</b> ${response.profit} টাকা<br>
                                <b>মোট ঋণ + লাভ:</b> ${response.total_result} টাকা<br>
                                <b>পরিশোধিত ঋণ:</b> ${response.total_paid_loan} টাকা<br>
                                <b>মোট সঞ্চয়:</b> ${response.available_savings} টাকা<br>
                                <b>মোট কিস্তির সংখ্যা:</b> ${response.installment_limit} টি<br>
                                <b>পরিশোধিত কিস্তি:</b> ${response.total_installments} টি<br>
                                <b>প্রতি কিস্তির পরিমাণ:</b> ${response.installment_amount} টাকা<br>
                                <b>বাকি পরিমাণ:</b> ${response.remaining_amount} টাকা`
                            );
                        }
                    }
                });
            }
        });
    });

// <b>মোট সঞ্চয়:</b> ${response.savings} টাকা<br>
// <b>উপলব্ধ সঞ্চয় (উত্তোলন বাদে):</b> ${response.available_savings} টাকা<br>
</script>
<script>
    $(document).ready(function() {
        $('#widthrawal_amount').on('input change', function() {
            // মোট সঞ্চয়ের মান নিয়ে আসা (string to float)
            let totalSavings = parseFloat($('#total_savings').val()) || 0;
            // উত্তোলনের মান নিয়ে আসা (string to float)
            let withdrawal = parseFloat($(this).val()) || 0;

            if (withdrawal > totalSavings) {
                alert('উত্তোলনকৃত পরিমাণ মোট সঞ্চয়ের পরিমাণের বেশি হতে পারবে না।');
                $(this).val(''); // ফিল্ড খালি করে দাও
            }
        });
    });
</script>
@endsection


@endsection