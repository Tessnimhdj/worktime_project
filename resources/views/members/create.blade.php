@extends('layouts.app')
@section('content')
    <div class="container">
        <div class="row">
            <div class="col-sm-6 mx-auto">
                <div class="card card-warning">
                    <div class="card-header">
                        <h3 class="card-title">
                            إضافة موظف جديد
                        </h3>
                    </div>
                    @if ($errors->any())
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                    {{ $errors }}
                    <form action="{{ route('members.store') }}" method="POST">
                        @csrf
                        <div class="card-body">


                            <div class="mb-3">
                                <label class="form-label">
                                    الاسم
                                </label>
                                <input type="text" class="form-control" name="firstname">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    اللقب
                                </label>
                                <input type="text" class="form-control" name="lastname">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    المهنة
                                </label>
                                <input type="text" class="form-control" name="job_title">
                            </div>
                            <div class="mb-3">
                                <label class="form-label">
                                    رقم الهاتف
                                </label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror"
                                    name="phone">
                                @error('phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror

                            </div>
                        </div>
                        <div class="card-footer">
                            <button type="submit" class="btn btn-primary">
                                إضافة
                            </button>
                            <button type="reset" class="btn btn-light">
                                تفريغ الحقول
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
@endsection
