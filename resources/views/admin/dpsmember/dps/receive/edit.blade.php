@extends('admin.layouts.app')

@section('title')
ডিপিএস গ্রহণ এডিট
@endsection

@section('content')
<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">
                <div class="card card-primary">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস গ্রহণ এডিট করুন (Serial: {{ $receive->serial }})</h3>
                        <a href="{{ route('admin.dps-receive.index') }}" class="btn btn-success float-right">
                            <i class="fa fa-angle-left"></i> পূর্বে ফিরে যান
                        </a>
                    </div>

                    <form action="{{ route('admin.dps-receive.update', $receive->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <input type="hidden" name="signature" value="{{ auth()->guard('admin')->user()->name }}">
                        <input type="hidden" name="serial" value="{{ old('serial', $receive->serial) }}">

                        <div class="card-body">
                            <div class="row">






                                <div class="form-group col-md-6">
                                    <label>সদস্য</label>
                                    <select name="member_id" id="member_id" class="form-control select2">
                                        <option value="">সদস্য নির্বাচন করুন</option>
                                        @foreach($members as $member)
                                        <option value="{{ $member->id }}" {{ $receive->member_id == $member->id ? 'selected' : '' }}>
                                            {{ $member->name }}
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <!-- <input type="hidden" name="member_loan" id="member_loan" value="{{ $receive->serial }}"> -->

                                <div class="form-group col-md-6">
                                    <label>ডিপিএস</label>
                                    {{--<select name="member_loan" id="member_loan" class="form-control select2">
                                        <option value="">ডিপিএস নির্বাচন করুন</option>
                                        @foreach($memberDps as $dps)
                                            <option value="{{ $dps->id }}" {{ $receive->dps_id == $dps->id ? 'selected' : '' }}>
                                                {{ $dps->serial }}
                                            </option>
                                        @endforeach
                                    </select>--}}

                                    <select name="member_loan" id="member_loan" class="form-control select2">
                                        {{-- এখানে options ডায়নামিকভাবে জাভাস্ক্রিপ্ট থেকে লোড হবে --}}
                                    </select>

                                </div>

                                <div class="form-group col-md-6">
                                    <label>পরিমাণ</label>
                                    <input id="amount" readonly type="number" name="amount" class="form-control" value="{{ old('amount', $receive->amount) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>সঞ্চয়</label>
                                    <input id="savings_amount" type="number" step="0.01" name="savings_amount" class="form-control" value="{{ old('savings_amount', $receive->savings_amount) }}">
                                </div>

                                 <div class="form-group col-md-6">
                                    <label for="date">ডিপিএস তারিখ </label>
                                    <input required class="form-control" id="dps_date" readonly value="{{ old('dps_date', $receive->dps->dps_date) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>তারিখ</label>
                                    <input id="date" type="date" name="date" class="form-control" value="{{ old('date', $receive->date) }}">
                                </div>

                                <div class="form-group col-md-6">
                                    <label>স্ট্যাটাস</label>
                                    <select name="status" class="form-control">
                                        <option value="1" {{ $receive->status == 1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $receive->status == 0 ? 'selected' : '' }}>Deactive</option>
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

<!-- <script>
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

    function loadDpsDetails(loanId) {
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
                },
                error: function() {
                    $('#total_amount').html(`<span class="text-danger">ডিপিএস তথ্য পাওয়া যায়নি।</span>`);
                }
            });
        } else {
            $('#total_amount').html('');
        }
    }

    $(document).ready(function() {
        $('.select2').select2();

        let selectedMemberId = '{{ $receive->member_id }}';
        let selectedLoanId = '{{ $receive->dps_id }}';

        // === ডিফল্ট member_id এবং তার DPS show ===
        if (selectedMemberId) {
            $.ajax({
                url: `{{ url('/admin/dps-member') }}/${selectedMemberId}/dps`,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">ডিপিএস নির্বাচন করুন</option>';
                    res.forEach(function(dps) {
                        options += `<option value="${dps.id}" ${selectedLoanId == dps.id ? 'selected' : ''}>${dps.serial}</option>`;
                    });
                    $('#member_loan').html(options);

                    // ডিফল্ট সিলেক্ট করা DPS এর details লোড
                    if (selectedLoanId) {
                        $('#member_loan').val(selectedLoanId).trigger('change');
                        loadDpsDetails(selectedLoanId);
                    }
                }
            });
        }

        // === member পরিবর্তন হলে ===
        $('#member_id').change(function() {
            let memberId = $(this).val();
            if (memberId) {
                $.ajax({
                    url: `{{ url('/admin/dps-member') }}/${memberId}/dps-details`,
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
                        $('#dps_date').val(data.dps_date);
                        $('#member_loan').val(data.dps_id); // hidden input
                    },
                    error: function() {
                        $('#total_amount').html(`<span class="text-danger">সদস্যের তথ্য পাওয়া যায়নি।</span>`);
                        $('#amount').val('');
                        $('#savings_amount').val('');
                        $('#dps_date').val('');
                        $('#member_loan').val('');
                    }
                });
            } else {
                $('#total_amount').html('');
                $('#amount').val('');
                $('#savings_amount').val('');
                $('#dps_date').val('');
                $('#member_loan').val('');
            }
        });


        // === DPS পরিবর্তন হলে ===
        $('#member_loan').change(function() {
            let loanId = $(this).val();
            loadDpsDetails(loanId);
        });
    });
</script> -->





<!-- old -->
 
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

    function loadDpsDetails(loanId) {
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
                },
                error: function() {
                    $('#total_amount').html(`<span class="text-danger">ডিপিএস তথ্য পাওয়া যায়নি।</span>`);
                }
            });
        } else {
            $('#total_amount').html('');
        }
    }

    $(document).ready(function() {
        $('.select2').select2();

        let selectedMemberId = '{{ $receive->member_id }}';
        let selectedLoanId = '{{ $receive->dps_id }}';

        if (selectedMemberId) {
            $.ajax({
                url: `{{ url('/admin/dps-member') }}/${selectedMemberId}/dps`,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">ডিপিএস নির্বাচন করুন</option>';
                    res.forEach(function(dps) {
                        options += `<option value="${dps.id}" ${selectedLoanId == dps.id ? 'selected' : ''}>${dps.serial}</option>`;
                    });
                    $('#member_loan').html(options);
                    $('#member_loan').val(selectedLoanId).trigger('change');
                    loadDpsDetails(selectedLoanId);
                }
            });
        }

        $('#member_id').change(function() {
            let memberId = $(this).val();
            if (memberId) {
                $.ajax({
                    url: `{{ url('/admin/dps-member') }}/${memberId}/dps`,
                    type: 'GET',
                    success: function(res) {
                        let options = '<option value="">ডিপিএস নির্বাচন করুন</option>';
                        res.forEach(function(dps) {
                            options += `<option value="${dps.id}">${dps.serial}</option>`;
                        });
                        $('#member_loan').html(options);
                        $('#total_amount').html('');
                    }
                });
            } else {
                $('#member_loan').html('<option value="">প্রথমে সদস্য নির্বাচন করুন</option>');
                $('#total_amount').html('');
            }
        });

        $('#member_loan').change(function() {
            let loanId = $(this).val();
            loadDpsDetails(loanId);
        });
    });
</script>
@endsection