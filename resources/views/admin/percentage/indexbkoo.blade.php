@extends('admin.layouts.app')

@section('title')
Update Percentage
@endsection


@section('content')

<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">Update Percentage</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Home</a></li>
                    <li class="breadcrumb-item active">Update percentage</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="row">
            @can('view percentage')
            <div class="col-12 mb-3 text-right">
                <a href="{{ route('admin.percentages.index') }}" class="btn btn-success">Back</a>
            </div>
            @endcan

            <div class="col-md-7 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">Update percentage</h3>
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.percentages.update',$data->id) }}" method="POST">
                        @csrf
                        @method('put')
                        <div class="card-body">


                            <div class="row">
                                <div class="form-group col-md-12">
                                    <label for="weekly">Weekly</label>
                                    <input value="{{ $data->weekly}}" type="weekly" name="weekly" class="form-control @error('weekly') is-invalid @enderror" id="weekly" placeholder="Enter Weekly">
                                    @error('weekly')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-12">
                                    <label for="amount">Amount</label>
                                    <input value="{{ $data->amount}}" type="number" name="amount" class="form-control @error('amount') is-invalid @enderror" id="amount" placeholder="Enter Amount">
                                    @error('amount')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-12">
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