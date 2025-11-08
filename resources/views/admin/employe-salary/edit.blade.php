@extends('admin.layouts.app')

@section('title')
বেতন আপডেট করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-7 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">বেতন আপডেট করুন</h3>
                        @can('view salary')

                        <a href="{{ route('admin.employe-salary.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>

                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.employe-salary.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card-body">


                            <div class="row">

                                <div class="form-group col-lg-12">
                                    <label for="employe_id">স্টাফ <span class="text-danger">*</span></label>
                                    <select name="employe_id" id="employe_id" class="form-control select2 @error('employe_id') is-invalid @enderror">
                                        @foreach($staff as $item)
                                        <option value="{{$item->id}}" {{ $data->employe_id == $item->id ? 'selected' : '' }}>{{$item->name}}</option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="form-group col-lg-12">
                                    <label for="date">তারিখ <span class="text-danger">*</span></label>
                                    <input value="{{ $data->date}}" type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" placeholder="তারিখ" required>
                                    @error('date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-lg-12">
                                    <label for="amount">পরিমাণ <span class="text-secondary text-sm">(টাকা)</span><span class="text-danger">*</span></label>
                                    <input value="{{ $data->amount}}" type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="পরিমাণ" required>
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-lg-12">
                                    <label for="status">Status</label>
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

                </div>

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