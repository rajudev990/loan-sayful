@extends('admin.layouts.app')

@section('title')
ডিপিএস
@endsection


@section('content')


<section class="content pt-5">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-7 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ডিপিএস</h3>
                        @can('view investment')
                        <a href="{{ route('admin.dps-settings.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>
                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.dps-settings.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')
                        <div class="card-body">


                            <div class="row">


                                <div class="form-group col-md-12">
                                    <label for="type">ডিপিএস সীমা (বছর)<span class="text-danger">*</span></label>
                                    <input type="number" value="{{$data->type}}" name="type" class="form-control @error('type') is-invalid @enderror" id="type" placeholder="1">
                                    @error('type')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="percentage">ডিপিএস (%) <span class="text-danger">*</span></label>
                                    <input percentage="number" value="{{$data->percentage}}" name="percentage" class="form-control @error('percentage') is-invalid @enderror" id="percentage" placeholder="10">
                                    @error('percentage')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-12">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{$data->status==1 ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{$data->status==0 ? 'selected' : '' }}>Deactive</option>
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

@endsection


@endsection