@extends('admin.layouts.app')

@section('title')

শতাংশ আপডেট করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-8 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">শতাংশ আপডেট করুন</h3>
                        @can('view percentage')
                        <a href="{{ route('admin.percentages.index') }}" class="btn btn-success float-right"><i class="fa fa-arrow-left"></i>পূর্বে ফিরে যান</a>
                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.percentages.update',$data->id) }}" method="POST">
                        @csrf
                        @method('put')
                        <div class="card-body">


                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="weekly">সাপ্তাহিক / মাসিক <span class="text-danger">*</span></label>
                                    <select name="weekly" id="weekly" class="form-control @error('weekly') is-invalid @enderror">
                                        <option value="Weekly" {{$data->weekly=='Weekly' ? 'selected' : '' }}>Weekly</option>
                                        <!-- <option value="Monthly" {{$data->weekly=='Monthly' ? 'selected' : '' }}>Monthly</option> -->
                                    </select>
                                </div>


                                <div class="form-group col-md-12">
                                    <label for="amount">পরিমাণ (%) <span class="text-danger">*</span></label>
                                    <input value="{{ $data->amount}}" type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="Enter Amount">
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-12">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ $data->status==1 ? 'selected' : ''  }}>Active</option>
                                        <option value="0" {{ $data->status==0 ? 'selected' : ''  }}>Deactive</option>
                                    </select>
                                </div>


                            </div>




                        </div>
                        <!-- /.card-body -->
                        <div class="card-footer d-flex justify-content-end">
                            <button type="submit" class="btn btn-info"><i class="fa fa-edit"></i> আপডেট করুন</button>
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