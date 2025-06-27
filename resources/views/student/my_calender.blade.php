@extends('layouts.app')
@section('style')
@endsection
@section('content')
    <div class="col-md-12">
        <div class="card mb-4">
            <div class="card-header">
                <h3 class="card-title">My Calender</h3>
                <div class="card-tools">

                </div>
            </div>
            <div class="col-md-12">
                <div id="calendar"></div>

            </div>
        </div>

    </div>
@endsection
@section('script')
    <script src='{{ asset('dist/FullCalendar/index.global.js') }}'></script>
    <script>
        var events = [];
        @foreach ($getMyTimtable as $value)
            @foreach ($value['week'] as $week)
                events.push({
                    title: "{{ $value['name'] }}",
                    daysOfWeek: [{{ $week['full_calendar_day'] }}],
                    startTime: "{{ $week['start_time'] }}",
                    endTime: "{{ $week['end_time'] }}",
                });
            @endforeach
        @endforeach
        var calendarID = document.getElementById('calendar');
        var calendar = new FullCalendar.Calendar(calendarID, {
            headerToolbar: {
                left: 'prev,next today',
                center: 'title',
                right: 'dayGridMonth,timeGridWeek,timeGridDay,listMonth'
            },
            intialDate: '<?= date('Y-m-d') ?>',
            navLinks: true,
            editable: false,
            events: events,
        });
        calendar.render();
    </script>
@endsection
