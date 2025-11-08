@extends('admin.layouts.app')

@section('title')
বেতন যোগ করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-7 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">বেতন যোগ করুন</h3>
                        @can('view salary')
                        <div class="col-12 mb-3 text-right">
                            <a href="{{ route('admin.employe-salary.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        </div>
                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.employe-salary.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card-body">


                            <div class="row">

                                <div class="form-group col-lg-12">
                                    <label for="employe_id">স্টাফ <span class="text-danger">*</span></label>
                                    <select name="employe_id" id="employe_id" class="form-control select2 @error('employe_id') is-invalid @enderror">
                                        @foreach($staff as $item)
                                        <option value="{{$item->id}}">{{$item->name}}</option>
                                        @endforeach
                                    </select>
                                </div>


                                <div class="form-group col-lg-12">
                                    <label for="date">তারিখ <span class="text-danger">*</span></label>
                                    <input type="date" name="date" class="form-control @error('date') is-invalid @enderror" id="date" placeholder="তারিখ" required>
                                    @error('date')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-lg-12">
                                    <label for="amount">পরিমাণ <span class="text-secondary text-sm">(টাকা)</span><span class="text-danger">*</span></label>
                                    <input type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="পরিমাণ" required>
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-lg-12">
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