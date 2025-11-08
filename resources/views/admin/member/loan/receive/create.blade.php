@extends('admin.layouts.app')

@section('title')
ঋণ গ্রহণ
@endsection

@section('content')

@php
$latestSerial = \App\Models\LoanReceive::max('serial');
$nextSerial = $latestSerial ? $latestSerial + 1 : 1;
@endphp

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ঋণ গ্রহণ</h3>
                        @can('view loan-receive')
                        <a href="{{ route('admin.loan-receive.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"></i> পূর্বে ফিরে যান</a>
                        @endcan
                    </div>

                    <form id="quickForm" action="{{ route('admin.loan-receive.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')

                        <input type="hidden" value="{{ auth()->guard('admin')->user()->name }}" name="signature">
                        <input type="hidden" value="{{ old('serial', $nextSerial) }}" name="serial">

                        <div class="card-body">
                            <div class="row">



                                <div class="form-group col-md-6">
                                    <label for="group_id">গ্রুপ নাম <span class="text-danger">*</span></label>
                                    <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                        <option value="">গ্রুপ নির্বাচন করুন</option>
                                        @foreach($groups as $group)
                                        <option value="{{ $group->id }}">{{ $group->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('group_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                
                                <div class="form-group col-md-6">
                                    <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="select2 @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                        <!-- <option value="">সদস্য নির্বাচন করুন</option>
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach -->
                                    </select>
                                    @error('member_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="member_loan">সদস্যের লোন সংখ্যা <span class="text-danger">*</span></label>
                                    <select name="member_loan" id="member_loan" class="select2 @error('member_loan') is-invalid @enderror" style="width: 100%;">
                                        <option value="">প্রথমে সদস্য নির্বাচন করুন</option>
                                    </select>
                                    @error('member_loan') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="amount">পরিমাণ <span class="text-danger">*</span></label>
                                    <input readonly type="number" name="amount" required class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="৫০০০০">
                                    @error('amount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="savings_amount">সঞ্চয়ের পরিমাণ <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" name="savings_amount" required class="form-control @error('savings_amount') is-invalid @enderror" id="savings_amount" placeholder="200">
                                    @error('savings_amount') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="date">তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="date" value="{{ old('date', \Carbon\Carbon::now()->format('Y-m-d')) }}" required class="form-control @error('date') is-invalid @enderror" id="date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="date">লোনের তারিখ </label>
                                    <input required class="form-control" id="loan_date" readonly>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="date">লোনের দিন <span class="text-danger">*</span></label>
                                    <input required class="form-control" id="loan_day" readonly>
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-12">
                                    <p id="total_amount" class="mt-2 text-success font-weight-bold"></p>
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
    function formatBDTWithDecimal(num) {
    num = parseFloat(num).toFixed(2);
    let parts = num.split('.');
    let taka = parts[0];
    let paisa = parts[1];

    let formattedTaka = '';
    let len = taka.length;

    if (len > 3) {
        let lastThree = taka.substring(len - 3);
        let otherNumbers = taka.substring(0, len - 3);
        formattedTaka = otherNumbers.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
    } else {
        formattedTaka = taka;
    }

    return formattedTaka + '.' + paisa;
}
$(document).ready(function() {
    // গ্রুপ অনুযায়ী মেম্বারদের দেখাবে (Loan table অনুযায়ী)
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
                    $('#total_amount').html('');
                    $('#amount').val('');
                    $('#savings_amount').val('');
                    $('#loan_date').val('');
                    $('#loan_day').val('');
                },
                error: function() {
                    $('#member_id').html('<option value="">সদস্য পাওয়া যায়নি</option>');
                }
            });
        } else {
            $('#member_id').html('<option value="">গ্রুপ নির্বাচন করুন</option>');
            $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
            $('#total_amount').html('');
            $('#amount').val('');
            $('#savings_amount').val('');
            $('#loan_date').val('');
            $('#loan_day').val('');
        }
    });

    // সদস্য অনুযায়ী loan গুলো আনবে
    $('#member_id').change(function() {
        let memberId = $(this).val();
        if (memberId) {
            $.ajax({
                url: `{{ url('/admin/member') }}/${memberId}/loans`,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">লোন নির্বাচন করুন</option>';
                    res.forEach(function(loan) {
                        options += `<option value="${loan.id}">${loan.serial}</option>`;
                    });
                    $('#member_loan').html(options);
                    $('#total_amount').html('');
                    $('#amount').val('');
                    $('#savings_amount').val('');
                    $('#loan_date').val('');
                    $('#loan_day').val('');
                },
                error: function() {
                    $('#member_loan').html('<option value="">লোন পাওয়া যায়নি</option>');
                }
            });
        } else {
            $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
            $('#total_amount').html('');
            $('#amount').val('');
            $('#savings_amount').val('');
            $('#loan_date').val('');
            $('#loan_day').val('');
        }
    });

    // আগের মতই member_loan onchange হলে loan details দেখাবে
    $('#member_loan').change(function() {
        let loanId = $(this).val();
        if (loanId) {
            $.ajax({
                url: `{{ url('/admin/loan') }}/${loanId}/details`,
                type: 'GET',
                success: function(data) {
                    $('#total_amount').html(`
                        মূল ঋণের পরিমাণ: <strong>${formatBDTWithDecimal(data.loan_amount)}</strong><br>
                        লাভ (${data.percentage}%): <strong>${formatBDTWithDecimal(data.profit)}</strong><br>
                        সর্বমোট পরিশোধ: <strong>${formatBDTWithDecimal(data.total)}</strong><br>
                        কিস্তির সংখ্যা (${data.installment_limit}): <strong>${formatBDTWithDecimal(data.installment)} প্রতি কিস্তি</strong><br>
                        মোট পরিশোধিত: <strong>${formatBDTWithDecimal(data.received_amount)}</strong><br>
                        অবশিষ্ট টাকা: <strong>${formatBDTWithDecimal(data.balance)}</strong><br>
                        মোট সঞ্চয়: <strong>${formatBDTWithDecimal(data.available_savings)}</strong><br>
                    `);
                    $('#amount').val(parseFloat(data.installment).toFixed(2));
                    // $('#savings_amount').val(parseFloat(data.available_savings).toFixed(2));
                    $('#loan_date').val(data.loan_date);
                    $('#loan_day').val(data.loan_day);
                },
                error: function() {
                    $('#total_amount').html(`<span class="text-danger">ঋণের তথ্য পাওয়া যায়নি।</span>`);
                    $('#amount').val('');
                    $('#savings_amount').val('');
                    $('#loan_date').val('');
                    $('#loan_day').val('');
                }
            });
        } else {
            $('#total_amount').html('');
            $('#amount').val('');
            $('#savings_amount').val('');
            $('#loan_date').val('');
            $('#loan_day').val('');
        }
    });
});


</script>
@endsection