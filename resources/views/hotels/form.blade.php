<form action="{{ $action }}" method="GET" class="search" data-loading="Mencari…">
    <div class="group">
        @isset($cities)
            <div class="row-field">
                <label for="city">Kota</label>
                <input type="text" name="city" id="city" class="form-control" list="cities" required maxlength="80"
                    autocomplete="off" placeholder="Bandung" value="{{ request('city') }}">
                <datalist id="cities">
                    @foreach ($cities as $city)
                        <option value="{{ $city }}"></option>
                    @endforeach
                </datalist>
            </div>
        @endisset
        <div class="row-field">
            <label for="from">Check-in</label>
            <input type="date" name="from" id="from" class="form-control" required value="{{ request('from', $stay['from'] ?? null) }}">
        </div>
        <div class="row-field">
            <label for="to">Check-out</label>
            <input type="date" name="to" id="to" class="form-control" required value="{{ request('to', $stay['to'] ?? null) }}">
        </div>
        <div class="row-field">
            <label for="adults">Tamu dewasa</label>
            <input type="number" name="adults" id="adults" class="form-control" min="1" max="8" required data-stepper
                value="{{ request('adults', 2) }}">
        </div>
    </div>
    <button type="submit" class="btn btn-primary">{{ $button }}</button>
</form>
@if ($errors->any())
    <div class="alert alert-danger mt-3" role="alert">{{ $errors->first() }}</div>
@endif
