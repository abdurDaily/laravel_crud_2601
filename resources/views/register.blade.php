@extends('layout')
@section('content')
    <div class="my-4">
        <h2 class="mb-4">Student Register Form</h2>

        <form action="{{ route('std.store') }}" method="post" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <div class="col-lg-8">
                    <label for="std_name">Student Name: <span class="text-danger">*</span> </label>
                    <input type="text" placeholder="student name" name="std_name" class="form-control p-3 mb-3">

                    
                    <label for="std_email">Student Email:</label>
                    <input type="email" placeholder="student email" name="std_email" class="form-control p-3 mb-3">


                    
                    <label for="std_phone">Student Phone Number: <span class="text-danger">*</span></label>
                    <input type="text" placeholder="student phone number " name="std_phone" class="form-control p-3 mb-3">


                    
                    <label for="std_phone">Student Bio:</label>
                    <textarea rows="4" name="" class="form-control" placeholder="student description" id=""></textarea>



                </div>
                <div class="col-lg-4">
                    <input type="file" id="std_img" name="std_img" hidden>
                    <label for="std_img">
                        <img  src="{{ asset('assets/images/placeholder.jpg') }}"  class="img-fluid" alt="">
                    </label>
                    <button class="btn btn-outline-secondary w-100 p-3 mt-2 rounded-0">Upload</button>
                </div>
            </div>

        </form>

    </div>
@endsection
