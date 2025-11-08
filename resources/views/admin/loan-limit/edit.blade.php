@extends('admin.layouts.app')

@section('title')
Update Loan Limit
@endsection


@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Update Loan Limit</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Update Loan Limit</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            @can('view loanlimit')
            <div class="col-12 mb-3 text-right">
                <a href="{{ route('admin.loan-limits.index') }}" class="btn btn-success">Back</a>
            </div>
            @endcan

            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">Update Loan Limit</h3>
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.loan-limits.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card-body">


                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="limit">Limit</label>
                                    <input value="{{ $data->limit}}" type="number" name="limit" class="form-control @error('limit') is-invalid @enderror" id="limit" placeholder="Enter Limit">
                                    @error('limit')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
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