@extends('admin.layouts.app')

@section('title')
ডিপিএস সদস্য আপডেট করুন
@endsection


@section('content')

<section class="content pt-4">
    <div class="container-fluid">
        <div class="row">

            <div class="col-md-12">
                <div class="card card-cyan">
                    <div class="card-header">
                        <h3 class="card-title">আপডেট {{ $data->name}}</h3>
                        @can('view dps-member')

                        <a href="{{ route('admin.dps-members.index') }}" class="btn btn-success float-right"><i class="fa fa-angle-left"> পূর্বে ফিরে যান</i></a>

                        @endcan

                    </div>
                    <!-- /.card-header -->
                    <form id="quickForm" action="{{ route('admin.dps-members.update',$data->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('put')


                        <input value="{{ $data->serial}}" type="hidden" name="serial">

                        <div class="card-body">


                            <div class="row">



                                <div class="form-group col-md-6">
                                    <label for="name">পূর্ণ নাম <span class="text-danger">*</span></label>
                                    <input required type="text" name="name" class="form-control @error('name') is-invalid @enderror" id="name" placeholder="পূর্ণ নাম লিখুন" value="{{ $data->name }}">
                                    @error('name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="f_name">পিতার নাম <span class="text-danger">*</span></label>
                                    <input required type="text" name="f_name" class="form-control @error('f_name') is-invalid @enderror" id="f_name" placeholder="পূর্ণ নাম লিখুন" value="{{ $data->f_name }}">
                                    @error('f_name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="f_name">মাতার নাম <span class="text-danger">*</span></label>
                                    <input required type="text" name="m_name" class="form-control @error('m_name') is-invalid @enderror" id="m_name" placeholder="পূর্ণ নাম লিখুন" value="{{ $data->f_name }}">
                                    @error('m_name')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="phone">ফোন নম্বর <span class="text-danger">*</span></label>
                                    <input value="{{ $data->phone }}" required type="number" name="phone" class="form-control @error('phone') is-invalid @enderror" id="phone" placeholder="ফোন নম্বর লিখুন">
                                    @error('phone')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="dob">জন্ম তারিখ <span class="text-danger">*</span></label>
                                    <input value="{{ $data->dob }}" required type="date" name="dob" class="form-control @error('dob') is-invalid @enderror" id="dob" placeholder="জন্ম তারিখ লিখুন">
                                    @error('dob')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="gender">লিঙ্গ <span class="text-danger">*</span></label>
                                    <select name="gender" id="gender" class="form-control @error('gender') is-invalid @enderror">
                                        <option value="Male" {{ $data->gender == 'Male' ? 'selected' : '' }}>Male </option>
                                        <option value="Female" {{ $data->gender == 'Female' ? 'selected' : '' }}>Female </option>
                                        <option value="Others" {{ $data->gender == 'Others' ? 'selected' : '' }}>Others</option>
                                    </select>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="address">ঠিকানা <span class="text-black-50">(Optional) </span></label>
                                    <input value="{{ $data->address }}" type="text" name="address" class="form-control @error('address') is-invalid @enderror" id="address" placeholder=" ঠিকানা লিখুন">
                                    @error('address')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                </div>


                                <div class="form-group col-md-6">
                                    <label for="national_id">জাতীয় পরিচয়পত্র <span class="text-black-50">(Optional)</span></label>
                                    <input value="{{ $data->national_id }}" type="file" name="national_id" class="form-control p-1 @error('national_id') is-invalid @enderror" id="national_id" placeholder="জাতীয় পরিচয়পত্র লিখুন">
                                    @error('national_id')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                    <div class="mt-2">
                                        @if($data->national_id)
                                        <img id="preview-image1" src="{{Storage::url($data->national_id) }}"
                                            alt="Current Profile Image" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="preview-image1" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="image"> ছবি <span class="text-black-50">(Optional)</span></label>
                                    <input value="{{ $data->image }}" type="file" name="image" class="form-control p-1 @error('image') is-invalid @enderror" id="image" placeholder=" ছবি দিন ">
                                    @error('image')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror
                                    <div class="mt-2">
                                        @if($data->image)
                                        <img id="preview-image" src="{{Storage::url($data->image) }}" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="preview-image" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="status">স্ট্যাটাস <span class="text-danger">*</span></label>
                                    <select name="status" id="status" class="form-control @error('status') is-invalid @enderror">
                                        <option value="1" {{ $data->status == '1' ? 'selected' : '' }}>Active</option>
                                        <option value="0" {{ $data->status == '0' ? 'selected' : '' }}>Deactive</option>
                                    </select>
                                </div>


                            </div>



                            <div class="row mt-4">
                                <div class="form-group col-md-3">
                                    <label for="file_1">ডকুমেন্ট ১ <span class="text-black-50">(optional)</span></label>
                                    <input value="{{ $data->file_1 }}" type="file" name="file_1" class="form-control p-1 @error('file_1') is-invalid @enderror" id="file_1">
                                    @error('file_1')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                    <div class="mt-2">
                                        @if($data->file_1)
                                        <img id="one" src="{{Storage::url($data->file_1) }}" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="one" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="file_2">ডকুমেন্ট ২ <span class="text-black-50">(optional)</span></label>
                                    <input value="{{ $data->file_2 }}" type="file" name="file_2" class="form-control p-1 @error('file_2') is-invalid @enderror" id="file_2">
                                    @error('file_2')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                    <div class="mt-2">
                                        @if($data->file_2)
                                        <img id="two" src="{{Storage::url($data->file_2) }}" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="two" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="file_3">ডকুমেন্ট ৩ <span class="text-black-50">(optional)</span></label>
                                    <input value="{{ $data->file_3 }}" type="file" name="file_3" class="form-control p-1 @error('file_3') is-invalid @enderror" id="file_3">
                                    @error('file_3')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                    <div class="mt-2">
                                        @if($data->file_3)
                                        <img id="three" src="{{Storage::url($data->file_3) }}" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="three" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="file_4">ডকুমেন্ট ৪ <span class="text-black-50">(optional)</span></label>
                                    <input value="{{ $data->file_4 }}" type="file" name="file_4" class="form-control p-1 @error('file_4') is-invalid @enderror" id="file_4">
                                    @error('file_4')
                                    <span class="text-danger">{{$message}}</span>
                                    @enderror

                                    <div class="mt-2">
                                        @if($data->file_4)
                                        <img id="four" src="{{Storage::url($data->file_4) }}" width="120" height="120" style="object-fit: cover; border-radius: 8px;">
                                        @else
                                        <img id="four" src="" width="120" height="120" style="object-fit: cover; border-radius: 8px;display:none;">
                                        @endif
                                    </div>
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
<script>
    document.getElementById('national_id').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image1');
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

<script>
    document.getElementById('f_image').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image2');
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

<script>
    document.getElementById('f_national_id').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image3');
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

<script>
    document.getElementById('m_image').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image4');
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

<script>
    document.getElementById('m_national_id').addEventListener('change', function(event) {
        const preview = document.getElementById('preview-image5');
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
<!--  -->
<script>
    document.getElementById('file_1').addEventListener('change', function(event) {
        const preview = document.getElementById('one');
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
<script>
    document.getElementById('file_2').addEventListener('change', function(event) {
        const preview = document.getElementById('two');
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
<script>
    document.getElementById('file_3').addEventListener('change', function(event) {
        const preview = document.getElementById('three');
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
<script>
    document.getElementById('file_4').addEventListener('change', function(event) {
        const preview = document.getElementById('four');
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