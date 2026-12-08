<ol class="steps" aria-label="Langkah pemesanan">
    @foreach (['Pilih kamar', 'Data & bayar', 'Voucher'] as $label)
        <li @class(['is-done' => $loop->iteration < $step, 'is-now' => $loop->iteration === $step])
            @if ($loop->iteration === $step) aria-current="step" @endif>
            <span>{!! $loop->iteration < $step ? '<i class="bi bi-check-lg"></i>' : $loop->iteration !!}</span>{{ $label }}
        </li>
    @endforeach
</ol>
