@extends('layouts.app')

@section('title', 'صفحه تسجيل دخول العمال') <!-- تملأ مكان @yield('title') -->

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 mx-auto">
                <form action="{{ route('attendances.store') }}" method="POST">
                    @csrf

                    {{-- <div class="mb-3">
                        <label class="form-label">
                            الموظف
                        </label>
                        <input type="text" class="form-control" name="member_id" value="1">
                    </div> --}}

                    <div class="mb-3">
                        <label class="form-label">اختر الموظف</label>
                        <select id="member" name="member_id" class="form-select">
                            <option value="">-- اختر موظفاً --</option>
                            @foreach ($members as $member)
                                <option value="{{ $member->id }}">
                                    {{ $member->firstname }} {{ $member->lastname }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="">اختر موظفاً </label>
                        <input type="text" name="barcode" id="barcode" class="form-control">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            توقيت الدخول
                        </label>
                        <input type="datetime-local" class="form-control" name="check_in">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">
                            توقيت الخروج
                        </label>
                        <input type="datetime-local" class="form-control" name="check_out">
                    </div>


                    <button type="submit" class="btn btn-primary">
                        إضافة
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('scripts')
    <script>
        window.addEventListener("DOMContentLoaded", function() {

            let barcode = document.getElementById('barcode');

            barcode.addEventListener("keyup", function() {
                fetch(`/memebers/getbybarcode/${barcode.value}`, {
                    method: "get",
                    headers: {
                        "Content-Type": "application/json"
                    }
                }).then(function(res) {
                    return res.json();
                }).then(function(data) {
                    let select = document.getElementById('member');

                    const option = select.querySelector(`option[value ='${data.member.id}']`)

                    if (option) {
                        option.selected = true;
                    }

                    let now = new Date();
                    console.log('Date Object: '+now);
                    let year = now.getFullYear();
                    console.log('getFullYear: ' + year);
                    let month = String(now.getMonth() + 1).padStart(2, '0');
                    let day = String(now.getDate()).padStart(2, '0');
                    let hours = String(now.getHours()).padStart(2, '0');
                    let minutes = String(now.getMinutes()).padStart(2, '0');
                    let localDatetime = `${year}-${month}-${day} ${hours}:${minutes}`;


                    document.querySelector('input[name="check_in"]').value = localDatetime;
                    document.querySelector('input[name="check_out"]').value = localDatetime;

                });
            });
        });
    </script>
@endpush
