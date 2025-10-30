@extends('layouts.app')

@section('title', 'تقرير الحضور')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-lg-10">
            <div class="card p-4 bg-white shadow rounded-3">
                <h4 class="mb-4 text-center">قائمة الحضور والانصراف</h4>

                <table class="table table-bordered table-striped text-center">
                    <thead class="table-dark">
                        <tr>
                            <th>#</th>
                            <th>اسم ولقب الموظف</th>
                            <th>الدخول</th>
                            <th>الخروج</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attendances as $index => $attendance)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $attendance->member->firstname . ' ' . $attendance->member->lastname }}</td>
                                <td>{{ $attendance->check_in }}</td>
                                <td>{{ $attendance->check_out ?? '---' }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if ($attendances->isEmpty())
                    <div class="alert alert-info text-center mt-3">
                        لا توجد سجلات حضور حالياً.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
