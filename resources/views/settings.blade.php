@extends('layouts.app')

@section('content')
    <div class="row">
        <form action="{{ route('settings.update') }}" method="POST" class="w-100 d-flex">
            @csrf
            <div class="col-md-6">
                <div class="card card-primary">
                    <div class="card-header">اعدادات التسعيرة</div>
                    <div class="card-body">
                        <div class="form-group">
                            <label>عنوان الموقع</label>
                            <input type="text" name="site_title" class="form-control"
                                value="{{old('site_title', App\Models\Setting::get('site_title')) }}">
                        </div>
                        <div class="form-group">
                            <label>التسعيرة العادية</label>
                            <input type="text" name="normal_rate" class="form-control"
                                value="{{App\Models\Setting::get('normal_rate') }}">
                        </div>
                        <div class="form-group">
                            <label>التسعيرة الليلية</label>
                            <input type="text" name="night_rate" class="form-control"
                                value="{{ App\Models\Setting::get('night_rate') }}">
                        </div>
                        <div class="form-group">
                            <label>التسعيرة بعد منتصف الليل</label>
                            <input type="text" name="after_midnight_rate" class="form-control"
                                value="{{ App\Models\Setting::get('after_midnight_rate') }}">
                        </div>
                    </div>
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">تحديث</button>
                    </div>
                </div>

            </div>
        </form>
        @if (session('success'))
            <script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'نجاح',
                        text: '{{ session('success') }}',
                        confirmButtonText: 'حسناً'
                    });
                });
            </script>
        @endif
    </div>
@endsection
