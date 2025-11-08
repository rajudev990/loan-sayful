@extends('admin.layouts.app')

@section('title')
ঋণ গ্রহণ
@endsection

@section('content')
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
                    <form id="quickForm" action="{{ route('admin.loan-receive.update', $data->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="signature" value="{{ auth()->guard('admin')->user()->name }}">
                        <input type="hidden" name="serial" value="{{ $data->serial }}">

                        <div class="card-body">
                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label for="group_id">গ্রুপ নাম <span class="text-danger">*</span></label>
                                    <select name="group_id" id="group_id" class="select2 @error('group_id') is-invalid @enderror" data-placeholder="গ্রুপ নির্বাচন করুন" style="width: 100%;">
                                        <option value="">গ্রুপ নির্বাচন করুন</option>
                                        @foreach($groups as $group)
                                        <option value="{{ $group->id }}" {{ $data->group_id == $group->id ? 'selected' : '' }}>
                                            {{ $group->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                    @error('group_id') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label>সদস্যের নাম <span class="text-danger">*</span></label>
                                    <select name="member_id" id="member_id" class="form-control">
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}" {{ old('member_id', $data->member_id) == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>সদস্যের লোন সংখ্যা <span class="text-danger">*</span></label>
                                    <select name="member_loan" id="member_loan" class="form-control">
                                        @foreach($loans as $loan)
                                        <option value="{{ $loan->id }}" {{ old('member_loan', $data->loan_id) == $loan->id ? 'selected' : '' }}>
                                            {{ $loan->member_loan }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>ঋণের পরিমাণ <span class="text-danger">*</span></label>
                                    <input readonly type="number" id="amount" name="amount" value="{{ number_format($data->amount,2,'.','') }}" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>সঞ্চয়ের পরিমাণ <span class="text-danger">*</span></label>
                                    <input type="number" id="savings_amount" step="0.01" name="savings_amount" value="{{ number_format($data->savings_amount,2,'.','') }}" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="date" value="{{ $data->date }}" class="form-control" required>
                                </div>
                                <div class="form-group col-md-6">
                                    <label>স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" class="form-control" required>
                                        <option value="1" {{ $data->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $data->status == 0 ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>
                                <div class="form-group col-md-12">
                                    <p id="total_amount" class="mt-2 text-success font-weight-bold"></p>
                                </div>
                            </div>
                        </div>
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-info"><i class="fa fa-edit"></i> আপডেট করুন</button>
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

        if (taka.length > 3) {
            let lastThree = taka.slice(-3);
            let other = taka.slice(0, -3);
            formattedTaka = other.replace(/\B(?=(\d{2})+(?!\d))/g, ",") + "," + lastThree;
        } else {
            formattedTaka = taka;
        }

        return formattedTaka + '.' + paisa;
    }

    function loadLoanDetails(loanId) {
        if (loanId) {
            let url = `{{ url('/admin/loan') }}/${loanId}/details`;
            $.get(url, function(data) {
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
            });
        } else {
            $('#total_amount').html('');
            $('#amount').val('');
        }
    }

    $(document).ready(function() {
        let selectedGroupId = '{{ old('
        group_id ', $data->group_id) }}';
        let selectedMemberId = '{{ old('
        member_id ', $data->member_id) }}';
        let selectedLoanId = '{{ old('
        member_loan ', $data->loan_id) }}';

        // group change → member load
        $('#group_id').change(function() {
            let groupId = $(this).val();
            if (groupId) {
                $.get(`{{ url('/admin/group') }}/${groupId}/loan-members`, function(res) {
                    let options = `<option value="">সদস্য নির্বাচন করুন</option>`;
                    res.forEach(function(item) {
                        options += `<option value="${item.member_id}">${item.member_name}</option>`;
                    });

                    $('#member_id').html(options);
                    $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
                    $('#total_amount').html('');
                    $('#amount').val('');

                    if (selectedMemberId) {
                        $('#member_id').val(selectedMemberId).trigger('change');
                        selectedMemberId = null; // so we don't trigger again
                    }
                });
            } else {
                $('#member_id').html('<option value="">সদস্য নির্বাচন করুন</option>');
                $('#member_loan').html('<option value="">লোন নির্বাচন করুন</option>');
                $('#total_amount').html('');
                $('#amount').val('');
            }
        });

        // member change → loan load
        $('#member_id').change(function() {
            let memberId = $(this).val();
            if (memberId) {
                $.get(`{{ url('/admin/member') }}/${memberId}/loans`, function(res) {
                    let options = `<option value="">লোন নির্বাচন করুন</option>`;
                    res.forEach(function(loan) {
                        options += `<option value="${loan.id}">${loan.serial}</option>`;
                    });

                    $('#member_loan').html(options);
                    $('#total_amount').html('');
                    $('#amount').val('');

                    if (selectedLoanId) {
                        $('#member_loan').val(selectedLoanId).trigger('change');
                        loadLoanDetails(selectedLoanId);
                        selectedLoanId = null; // so we don't trigger again
                    }
                });
            } else {
                $('#member_loan').html('<option value="">লোন নির্বাচন করুন</option>');
                $('#total_amount').html('');
                $('#amount').val('');
            }
        });

        // loan change → load loan details
        $('#member_loan').change(function() {
            let loanId = $(this).val();
            loadLoanDetails(loanId);
        });

        // Initial trigger when page loads
        if (selectedGroupId) {
            $('#group_id').val(selectedGroupId).trigger('change');
        }
    });
</script>
@endsection