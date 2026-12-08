@php
    $booking = $assignment->booking;
    $customer = $booking->user ?? null;

    $avatarColors = ['#ee8b7c', '#8c8cf0', '#7cc255', '#5fb0d4'];
    $avatarColor = $avatarColors[($booking->id ?? 0) % count($avatarColors)];

    $customerName = $customer->name ?? 'Customer';
    $initial = strtoupper(mb_substr($customerName, 0, 1));

    $photoPath = $customer->photo ?? null;
    $photoUrl = null;

    if ($photoPath) {
        if (\Illuminate\Support\Str::startsWith($photoPath, ['http://', 'https://'])) {
            $photoUrl = $photoPath;
        } elseif (\Illuminate\Support\Str::startsWith($photoPath, 'storage/')) {
            $photoUrl = asset($photoPath);
        } elseif (file_exists(public_path(ltrim($photoPath, '/')))) {
            $photoUrl = asset(ltrim($photoPath, '/'));
        } else {
            $photoUrl = asset('storage/' . ltrim($photoPath, '/'));
        }
    }
@endphp

<div class="incoming-card" data-assignment-id="{{ $assignment->id }}">

    <div class="person">
        <div class="avatar" style="background: {{ $avatarColor }};">
            {{ $initial }}

            @if($photoUrl)
                <img src="{{ $photoUrl }}" alt="{{ $customerName }}" onerror="this.remove()">
            @endif
        </div>

        <div>
            <b>{{ $customerName }}</b>
            <small>
                {{ $booking->place === 'home' ? 'Home Service' : ($booking->place === 'clinic' ? 'Klinik' : ($booking->place ?? '-')) }}
                · {{ $booking->phone ?? '-' }}
            </small>
        </div>
    </div>

    <div class="job-info">
        <div>
            <span>Treatment</span>
            <b>{{ $booking->treatment ?? '-' }}</b>
        </div>

        <div>
            <span>Tanggal</span>
            <b>
                {{ $booking->booking_date
                    ? \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d M Y')
                    : '-' }}
            </b>
        </div>

        <div>
            <span>Jam</span>
            <b>{{ $booking->booking_time ? substr($booking->booking_time, 0, 5) . ' WIB' : '-' }}</b>
        </div>

        <div>
            <span>Alamat</span>
            <b>{{ $booking->address ?? '-' }}</b>
        </div>
    </div>

    <div class="incoming-bottom">

        @if($assignment->status === 'pending')

            <span class="assignment-status pending">Menunggu Respons</span>

            <div class="assignment-actions">

                {{-- TERIMA --}}
                <form action="{{ route('therapist.assignment.accept', $assignment->id) }}" method="POST">
                    @csrf

                    <button type="submit" class="btn-accept">
                        <svg class="ic" viewBox="0 0 24 24">
                            <path d="M5 12.5l4.5 4.5L19 7.5" />
                        </svg>
                        Terima Pekerjaan
                    </button>
                </form>

                {{-- TOLAK (klik untuk membuka kolom alasan) --}}
                <details class="reject-box">

                    <summary class="btn-reject">
                        <svg class="ic" viewBox="0 0 24 24">
                            <path d="M6 6l12 12M18 6L6 18" />
                        </svg>
                        Tolak
                    </summary>

                    <form
                        class="reject-form"
                        action="{{ route('therapist.assignment.reject', $assignment->id) }}"
                        method="POST">
                        @csrf

                        <label class="reject-label" for="reason-{{ $assignment->id }}">
                            Alasan menolak
                        </label>

                        <textarea
                            id="reason-{{ $assignment->id }}"
                            name="rejection_reason"
                            class="reject-reason"
                            rows="3"
                            minlength="5"
                            maxlength="255"
                            placeholder="Contoh: jadwal bentrok / lokasi terlalu jauh"
                            required></textarea>

                        <button type="submit" class="btn-reject-confirm">
                            Kirim Penolakan
                        </button>
                    </form>

                </details>

            </div>

        @elseif($assignment->status === 'rejected')

            <span class="assignment-status rejected">Ditolak</span>

            @if($assignment->rejection_reason)
                <div class="rejection-info">
                    <b>Alasan:</b> {{ $assignment->rejection_reason }}
                </div>
            @endif

        @endif

    </div>

</div>