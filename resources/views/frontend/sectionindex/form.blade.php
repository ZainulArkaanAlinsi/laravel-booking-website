<form class="booking-bar" method="get" action="/rooms" aria-label="Cek ketersediaan kamar">
    <div>
        <label class="form-label" for="from">Check-in</label>
        <input type="date" name="from" id="from" class="form-control" required>
    </div>
    <div>
        <label class="form-label" for="to">Check-out</label>
        <input type="date" name="to" id="to" class="form-control" required>
    </div>
    <div>
        <label class="form-label" for="count">Jumlah tamu</label>
        <input type="number" name="count" id="count" class="form-control" value="1" min="1" required>
    </div>
    <button type="submit" class="btn btn-primary">Cek kamar</button>
</form>
