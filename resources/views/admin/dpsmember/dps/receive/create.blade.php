@extends('admin.layouts.app')

@section('title')
ডিপিএস গ্রহণ
@endsection

@section('content')

@php
$latestSerial = \App\Models\DpsReceive::max('serial');
$nextSerial = $latestSerial ? $latestSerial + 1 : 1;
@endphp

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস গ্রহণ ({{$nextSerial }})</h3>
                        @can('view dps-receive')
                        <a href="{{ route('admin.dps-receive.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"></i> পূর্বে ফিরে যান</a>
                        @endcan
                    </div>

                    <form id="quickForm" action="{{ route('admin.dps-receive.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')

                        <input type="hidden" value="{{ auth()->guard('admin')->user()->name }}" name="signature">
                        <input type="hidden" value="{{ old('serial', $nextSerial) }}" name="serial">

                        <div class="card-body">
                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label for="member_id">সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="select2 @error('member_id') is-invalid @enderror" data-placeholder="সদস্য নির্বাচন করুন" style="width: 100%;">
                                        <option value="">সদস্য নির্বাচন করুন</option>
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}">{{ $member->name }}</option>
                                        @endforeach
                                    </select>
                                    @error('member_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>

                                <!-- <input type="hidden" name="member_loan" id="member_loan" value=""> -->

                                <div class="form-group col-md-6">
                                    <label for="member_loan">সদস্যের ডিপিএস সংখ্যা <span class="text-danger">*</span></label>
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
                                    <label for="date">ডিপিএস তারিখ </label>
                                    <input required class="form-control" id="dps_date" readonly>
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="date">তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="date" value="{{ old('date', \Carbon\Carbon::now()->format('Y-m-d')) }}" required class="form-control @error('date') is-invalid @enderror" id="date">
                                    @error('date') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>




                                <div class="form-group col-md-6">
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


    // $(document).ready(function() {

    //     // শুধু সদস্য অনুযায়ী তথ্য আনবে
    //     $('#member_id').change(function() {
    //         let memberId = $(this).val();
    //         if (memberId) {
    //             $.ajax({
    //                 url: `{{ url('/admin/dps-member') }}/${memberId}/dps-details`,
    //                 type: 'GET',
    //                 success: function(data) {
    //                     $('#total_amount').html(`
    //     মূল ঋণের পরিমাণ: <strong>${formatBDTWithDecimal(data.loan_amount)}</strong><br>
    //     লাভ (${data.percentage}%): <strong>${formatBDTWithDecimal(data.profit)}</strong><br>
    //     সর্বমোট পরিশোধ: <strong>${formatBDTWithDecimal(data.total)}</strong><br>
    //     কিস্তির সংখ্যা (${data.installment_limit}): <strong>${formatBDTWithDecimal(data.installment)} প্রতি কিস্তি</strong><br>
    //     মোট পরিশোধিত: <strong>${formatBDTWithDecimal(data.received_amount)}</strong><br>
    //     অবশিষ্ট টাকা: <strong>${formatBDTWithDecimal(data.balance)}</strong><br>
    //     মোট সঞ্চয়: <strong>${formatBDTWithDecimal(data.available_savings)}</strong><br>
    // `);

    //                     $('#amount').val(parseFloat(data.installment).toFixed(2));
    //                     $('#dps_date').val(data.dps_date);

    //                     // hidden input এ serial / id সেট করব
    //                     $('#member_loan').val(data.dps_serial ?? data.dps_id);
    //                 },

    //                 error: function() {
    //                     $('#total_amount').html(`<span class="text-danger">সদস্যের তথ্য পাওয়া যায়নি।</span>`);
    //                     $('#amount').val('');
    //                     $('#savings_amount').val('');
    //                     $('#dps_date').val('');
    //                 }
    //             });
    //         } else {
    //             $('#total_amount').html('');
    //             $('#amount').val('');
    //             $('#savings_amount').val('');
    //             $('#dps_date').val('');
    //         }
    //     });

    // });

    $(document).ready(function() {

        // সদস্য অনুযায়ী loan গুলো আনবে
        $('#member_id').change(function() {
            let memberId = $(this).val();
            if (memberId) {
                $.ajax({
                    url: `{{ url('/admin/dps-member') }}/${memberId}/dps`,
                    type: 'GET',
                    success: function(res) {
                        let options = '<option value="">লোন নির্বাচন করুন</option>';
                        res.forEach(function(dps) {
                            options += `<option value="${dps.id}">${dps.serial}</option>`;
                        });
                        $('#member_loan').html(options);
                        $('#total_amount').html('');
                        $('#amount').val('');
                        $('#savings_amount').val('');
                        $('#dps_date').val('');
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
                $('#dps_date').val('');
            }
        });

        // আগের মতই member_loan onchange হলে loan details দেখাবে
        $('#member_loan').change(function() {
            let loanId = $(this).val();
            if (loanId) {
                $.ajax({
                    url: `{{ url('/admin/dps') }}/${loanId}/details`,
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
                        $('#dps_date').val(data.dps_date);
                    },
                    error: function() {
                        $('#total_amount').html(`<span class="text-danger">ঋণের তথ্য পাওয়া যায়নি।</span>`);
                        $('#amount').val('');
                        $('#savings_amount').val('');
                        $('#dps_date').val('');
                    }
                });
            } else {
                $('#total_amount').html('');
                $('#amount').val('');
                $('#savings_amount').val('');
                $('#dps_date').val('');
            }
        });
    });
</script>
@endsection