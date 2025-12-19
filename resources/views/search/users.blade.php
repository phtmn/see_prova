@if ($category == 'users')
<div class="px-0">
    <div class="list-group">

        @foreach ($users as $user)
        @if ($user->type === "user")

        <a href="{{ route('show.index', $user->id) }}"
            class="list-group-item list-group-item-action d-flex align-items-center py-3 user-item">

            <!-- Foto -->
            <img src="{{ $user->profile?->avatar ? Storage::url($user->profile->avatar) : asset('assets/img/u3.png') }}"
                alt="{{ $user->name }}"
                class="rounded-circle shadow-sm"
                style="width: 60px; height: 60px; object-fit: cover;">

            <!-- Nome e detalhes -->
            <div class="ms-3">
                <p class="fw-semibold mb-0">{{ $user->name }}</p>
                <small class="text-muted"> {{ $user->profile?->address_city ? $user->profile->address_city . ' ' . $user->profile->address_state : ' ' }}</small>
            </div>

        </a>

        @endif
        @endforeach

    </div>
</div>
@endif