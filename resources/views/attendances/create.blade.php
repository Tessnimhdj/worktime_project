@extends('layouts.app')

@section('title', 'صفحه تسجيل دخول العمال') <!-- تملأ مكان @yield('title') -->

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 mx-auto">
                <div class="card card-warning card-outline mb-4">

                    <div class="card-header">
                        <div class="card-title">
                            تسجيل أوقات الدخول والخروج
                        </div>
                    </div>


                    <div class="card-body">


                        <div class="row mb-3">
                            <label for="barcode" class="col-sm-2 col-form-label">
                                اختر الموظف
                            </label>
                            <div class="col-sm-10">
                                <input type="text" name="barcode" class="form-control" id="barcode" />
                            </div>
                        </div>

                        <div>
                            <h1 class="text-center" style="color: red;" id="member_fullname">
                            </h1>
                        </div>
                    </div>

                    <div class="card-footer">
                        <button type="button" id="clear-btn" class="btn float-end">تفريغ الحقول</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        window.addEventListener("DOMContentLoaded", function() {


            let barcode = document.getElementById('barcode');

            barcode.addEventListener("change", function() {
                fetch(`/memebers/getbybarcode/${barcode.value}`, {
                    method: "get",
                    headers: {
                        "Content-Type": "application/json"
                    }
                }).then(function(res) {
                    return res.json();
                }).then(function(data) {
                    document.getElementById('member_fullname').innerText = data.member.firstname +
                        ' ' + data.member.lastname;

                    let select = document.getElementById('member');


                    let now = new Date().toISOString();


                    fetch("/attendances/insert", {
                        method: 'post',
                        headers: {
                            "Content-Type": "application/json",
                            "X-CSRF-TOKEN": document.querySelector(
                                'meta[name="csrf-token"]').getAttribute("content")
                        },
                        body: JSON.stringify({
                            time: now,
                            id: data.member.id
                        })

                    }).then(function(response) {
                        return response.json();
                    }).then(function(data) {
                        console.log(data);

                        const memberName = `${data.firstname} ${data.lastname}`;
                        const status = data.status;

                        Swal.fire({
                            icon: 'success',
                            title: `تم تسجيل ${status}`,
                            text: `${status} الموظف: ${memberName}`,
                            showConfirmButton: false,

                            timer: 3000,
                        });



                    });

                });
            });
            let clearbtn = document.getElementById('clear-btn');

            clearbtn.addEventListener("click", function() {
                document.getElementById('barcode').value = '';
                document.getElementById('member_fullname').innerText = '';
                document.getElementById('barcode').focus();

            })


        });
    </script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush
