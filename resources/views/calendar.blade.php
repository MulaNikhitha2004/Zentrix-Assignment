@extends('layouts.app')

@section('content')

<div class="container mt-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h3>Calendar {{ now()->format('F Y') }}</h3>
                </div>
                <div class="card-body">

    {{-- Add Event Form --}}
    <h4 class="mb-3">Add Event</h4>

    <form action="{{ route('events.store') }}" method="POST" class="mb-4">
        @csrf

        <div class="row">
            <div class="col-md-5">
                <input type="text" name="title" class="form-control" placeholder="Event Title" required>
            </div>

            <div class="col-md-4">
                <input type="date" name="event_date" class="form-control" required>
            </div>

            <div class="col-md-3">
                <button type="submit" class="btn btn-success w-100">
                    Add Event
                </button>
            </div>
        </div>
    </form>

    <hr>

    {{-- Calendar Table --}}
    <table class="table table-bordered">

                        <thead>
                            <tr class="bg-light">
                                <th>Sun</th>
                                <th>Mon</th>
                                <th>Tue</th>
                                <th>Wed</th>
                                <th>Thu</th>
                                <th>Fri</th>
                                <th>Sat</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $now = now();
                                $firstDay = $now->copy()->startOfMonth();
                                $lastDay = $now->copy()->endOfMonth();
                                $startDate = $firstDay->copy()->startOfWeek();
                                $endDate = $lastDay->copy()->endOfWeek();
                                $currentDate = $startDate->copy();
                            @endphp
                            
                            @while($currentDate <= $endDate)
                                <tr>
                                    @for($i = 0; $i < 7; $i++)
                                        <td class="p-3 {{ $currentDate->month != $now->month ? 'text-muted' : '' }}" style="height:100px; vertical-align:top;">

    <strong>{{ $currentDate->day }}</strong>

    @foreach($events as $event)
        @if($event->event_date == $currentDate->format('Y-m-d'))
            <div class="badge bg-success mt-1 d-block">
                {{ $event->title }}
            </div>
        @endif
    @endforeach

</td>
                                        @php $currentDate->addDay(); @endphp
                                    @endfor
                                </tr>
                            @endwhile
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection