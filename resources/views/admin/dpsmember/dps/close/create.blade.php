@extends('admin.layouts.app')

@section('title')
ডিপিএস উত্তোলন করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">

                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস উত্তোলন করুন</h3>

                    </div>

                    <!-- /.card-header -->

                    <div class="card-body">

                        <div class="row">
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

                            <div class="form-group col-md-6">
                                <label for="dps_id">ডিপিএস টাকা </label>
                                <input type="text" id="dps_amount" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="dps_id">ডিপিএস রিসিভ টাকা </label>
                                <input type="text" id="dps_receive" class="form-control" readonly>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="dps_id">বাকি পরিমান </label>
                                <input type="text" id="due" class="form-control" readonly>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="dps_id">উত্তোলন টাকা </label>
                                <input type="text" name="amount" id="amount" class="form-control">
                            </div>


                        </div>

                    </div>
                    <div class="card-footer d-flex justify-content-end">
                        <button type="submit" class="btn btn-info"><i class="fa fa-save"></i> উত্তোলন করুন</button>
                    </div>

                    <!-- /.card-body -->
                </div>

            </div>



        </div>

    </div>
</section>

@endsection


@section('script')
<script>
    $(document).ready(function() {
        $('.select2').select2();

        // সদস্য নির্বাচন করলে ডিপিএস লোড হবে
        $('#member_id').on('change', function() {
            let memberId = $(this).val();
            $('#dps_id').html('<option>লোড হচ্ছে...</option>');

            $.ajax({
                url: '/admin/get-member-dps/' + memberId,
                type: 'GET',
                success: function(res) {
                    let options = '<option value="">ডিপিএস নির্বাচন করুন</option>';
                    $.each(res, function(index, dps) {
                        options += `<option value="${dps.id}">${dps.serial}</option>`;
                    });
                    $('#dps_id').html(options);
                },
                error: function() {
                    $('#dps_id').html('<option value="">ডিপিএস লোড ব্যর্থ</option>');
                }
            });
        });

        // ডিপিএস নির্বাচন করলে টাকার তথ্য লোড হবে
        $('#dps_id').on('change', function() {
            let dpsId = $(this).val();
            $('#dps_amount').val('লোড হচ্ছে...');

            if (dpsId) {
                $.ajax({
                    url: '/admin/get-dps-amount/' + dpsId,
                    type: 'GET',
                    success: function(res) {
                        $('#dps_amount').val(res.dpsamount);
                        $('#dps_receive').val(res.amount);
                        $('#due').val(res.dpsamount - res.amount);
                    },
                    error: function() {
                        $('#dps_amount').val('ডেটা লোড ব্যর্থ');
                        $('#dps_receive').val('ডেটা লোড ব্যর্থ');
                        $('#due').val('ডেটা লোড ব্যর্থ');
                    }
                });
            } else {
                $('#dps_amount').val('');
            }
        });


    });
</script>

@endsection