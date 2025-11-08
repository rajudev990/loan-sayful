@extends('admin.layouts.app')

@section('title')
ঋণ সীমা যোগ করুন
@endsection


@section('content')

<section class="content">
    <div class="container-fluid">
        <div class="row">


            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">ঋণ সীমা যোগ করুন</h3>
                        @can('view loanlimit')

                        <a href="{{ route('admin.loan-limits.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>

                        @endcan
                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.loan-limits.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('post')
                        <div class="card-body">



                            <div class="row">

                                <div class="form-group col-md-6">
                                    <label for="limit">সীমা</label>
                                    <input type="bigInteger" name="limit" class="form-control @error('limit') is-invalid @enderror" id="limit" placeholder="সীমা">
                                    @error('limit')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="status">স্ট্যাটাস</label>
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
                    <!-- /.card-body -->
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