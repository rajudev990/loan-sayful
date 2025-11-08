@extends('admin.layouts.app')

@section('title')
নতুন ব্যয় যুক্ত করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">নতুন ব্যয় যুক্ত করুন</h3>
                        @can('view expense')
                        <a href="{{ route('admin.expenses.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.expenses.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card-body">
                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label for="date">তারিখ <span class="text-danger">*</span></label>
                                    <input required type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" placeholder="তারিখ লিখুন">
                                    @error('date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="amount">পরিমাণ <span class="text-secondary text-sm">(টাকা)</span><span class="text-danger">*</span></label>
                                    <input required type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="পরিমাণ লিখুন">
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="reason">কারণ <span class="text-danger">*</span></label>
                                    <input required type="text" name="reason" class="form-control @error('reason') is-invalid @enderror" id="reason" placeholder="কারণ লিখুন">
                                    @error('reason')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1">Active</option>
                                        <option value="0">Deactive</option>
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

</section>

@section('script')
<script>
    document.getElementById('image').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image');
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();

            reader.onload = function(e) {
                preview.src = e.target.result;
                preview.style.display = 'block';
            }

            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
        }
    });
</script>
@endsection


@endsection