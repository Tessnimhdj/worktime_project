@extends('layouts.app')

@section('content')
    <div class="container">
        <span class="badge text-bg-danger">
            عدد الموظفين الكلي: {{ $members->count() }}
        </span>
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="card mt-4 mb-4">
            <div class="card-header">
                <h3 class="card-title">
                    قائمة الموظفين
                </h3>
                <div class="card-tools">
                    <a href="{{ route('members.create') }}" class="btn btn-warning">
                        <i class="bi bi-clipboard-check-fill"></i>
                        إضافة موظف جديد
                    </a>
                </div>
            </div>
            <div class="card-body p-0">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th style="width: 10px">#</th>
                            <th>
                                الاسم
                            </th>
                            <th>
                                اللقب
                            </th>
                            <th>
                                الوظيفة
                            </th>
                            <th>
                                الهاتف
                            </th>
                            <th>
                                الباركود
                            </th>
                            <th>
                                num
                            </th>
                            <th style="width: 40px">خيارات</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($members as $i => $member)
                            <tr class="align-middle">
                                <td>
                                    {{ $i + 1 }}
                                </td>
                                <td>
                                    {{ $member->firstname }}
                                </td>
                                <td>
                                    {{ $member->lastname }}
                                </td>
                                <td>
                                    {{ $member->job_title }}
                                </td>
                                <td>
                                    {{ $member->phone }}
                                </td>
                                <td>
                                    @if ($member->attendances->count() == 0)
                                        لا يملك سجل
                                    @else
                                        يملك
                                    @endif
                                </td>

                                <td>
                                    {{ $member->bar_code }}
                                </td>
                                <td>
                                    <a href="{{ route('members.show', ['id' => $member->id]) }}"
                                        class="btn btn-primary mb-2">
                                        عرض
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="100" class="text-center">
                                    لا توجد بيانات
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- /.card-body -->
        </div>
    </div>
@endsection
