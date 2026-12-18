@extends('layouts.app')
@section('content')
<div class="eyebrow">Scheduling</div><h1>Create appointment</h1><p>Station compatibility and overlap checks run on the server.</p>
<form method="POST" action="{{ route('appointments.store') }}" class="card" style="max-width:680px">@csrf
    <div class="field"><label for="client_id">Client</label><select id="client_id" name="client_id">@foreach($clients as $client)<option value="{{ $client->id }}" @selected(old('client_id') == $client->id)>{{ $client->name }}</option>@endforeach</select>@error('client_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="service_id">Service</label><select id="service_id" name="service_id">@foreach($services as $service)<option value="{{ $service->id }}" @selected(old('service_id') == $service->id)>{{ $service->category }} — {{ $service->name }} ({{ $service->duration_minutes }} min)</option>@endforeach</select>@error('service_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="staff_profile_id">Staff member</label><select id="staff_profile_id" name="staff_profile_id">@foreach($staff as $member)<option value="{{ $member->id }}" @selected(old('staff_profile_id') == $member->id)>{{ $member->name }}</option>@endforeach</select>@error('staff_profile_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="station_id">Station</label><select id="station_id" name="station_id">@foreach($stations as $station)<option value="{{ $station->id }}" @selected(old('station_id') == $station->id)>{{ $station->label }} — {{ $station->type }}</option>@endforeach</select>@error('station_id')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="start_at">Start time</label><input id="start_at" type="datetime-local" name="start_at" value="{{ old('start_at', now($salon->timezone)->format('Y-m-d\TH:i')) }}">@error('start_at')<div class="error">{{ $message }}</div>@enderror</div>
    <div class="field"><label for="notes">Client/service notes</label><textarea id="notes" name="notes" rows="4">{{ old('notes') }}</textarea></div>
    <button class="button" type="submit">Save appointment</button>
</form>
@endsection
