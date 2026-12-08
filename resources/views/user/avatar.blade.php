@if ($user->image)
    <img class="avatar" alt="Foto profil"
        src="{{ \Illuminate\Support\Str::startsWith($user->image, ['http://', 'https://']) ? $user->image : asset('storage/' . $user->image) }}">
@else
    <span class="avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr($user->Customer->name ?? $user->username, 0, 1)) }}</span>
@endif
