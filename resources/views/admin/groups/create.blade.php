@extends('admin.layouts.app')

@section('title')
গ্রুপ যোগ করুন
@endsection


@section('content')


<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-6 m-auto">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">গ্রুপ যোগ করুন</h3>
                        @can('view group')

                        <a href="{{ route('admin.groups.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>

                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.groups.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card-body">


                            <div class="row">
                                


                                <div class="form-group col-md-12">
                                    <label for="name">গ্রুপ নাম <span class="text-danger">*</span></label>
                                    <input required type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="গ্রুপ নাম লিখুন" value="{{ old('name') }}">
                                    @error('name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                 <div class="form-group col-md-12">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ old('status') == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ old('status') == '0' ? 'selected' : '' }}>Deactive</option>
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
</section>

@section('script')
<script>
</script>
@endsection


@endsection