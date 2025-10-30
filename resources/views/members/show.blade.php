@extends('layouts.app')

@section('content')
    <div class="container-fluid">
        <div class="row">
            
            <div class="col-md-3">
                <div class="card card-primary card-outline">
                    <div class="card-body box-profile">
                        <h3 class="profile-username text-center">
                            {{ $member->firstname }} {{ $member->lastname }}
                        </h3>
                        <p class="text-muted text-center">
                            المسمى الوظيفي:
                            {{ $member->job_title }}
                        </p>
                    </div>
                </div>
            </div>

           
            <div class="col-md-9">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">
                            تاريخ الدخول والخروج
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th style="width: 10px">#</th>
                                    <th>اليوم</th>
                                    <th>وقت الدخول</th>
                                    <th>وقت الخروج</th>
                                    <th>المدة</th>
                                    <th>السعر الكلي</th>
                                </tr>
                            </thead>
                            <tbody>
                              

                                @forelse ($member->attendances as $i => $attendance)
                                    <tr>
                                        <td>{{ $i + 1 }}</td>
                                        <td>
                                            @if ($attendance->check_in)
                                                {{ \Carbon\Carbon::parse($attendance->check_in)->translatedFormat('l d/m/Y') }}
                                            @else
                                                --
                                            @endif
                                        </td>
                                        <td>{{ $attendance->check_in }}</td>
                                        <td>{{ $attendance->check_out }}</td>
                                        <td>
                                            @if ($attendance->check_in && $attendance->check_out)
                                                @php
                                                    $checkin = \Carbon\Carbon::parse($attendance->check_in);
                                                    $checkout = \Carbon\Carbon::parse($attendance->check_out);
                                                    $diff = $checkin->diff($checkout);
                                                    $hours = $diff->h + $diff->i / 60;
                                                    $totalPrice = $hours * $normalRate;
                                                @endphp
                                                {{ $diff->format('%h ساعات %i دقيقة') }}
                                            @else
                                                <span class="badge bg-danger">غير متوفر</span>
                                            @endif
                                        </td>
                                        <td>
                                            @if ($attendance->check_in && $attendance->check_out)
                                                <span class="badge bg-success">
                                                    {{ number_format($totalPrice, 2) }} دج
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">--</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center">
                                            لا توجد بيانات حضور لهذا الموظف بعد.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
