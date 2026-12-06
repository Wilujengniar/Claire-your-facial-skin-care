                <div class="calendar-grid">

                    <!-- WEEKDAYS -->
                    @foreach(['Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab', 'Min'] as $weekday)

                    <div class="weekday">
                        {{ $weekday }}
                    </div>

                    @endforeach


                    <!-- CALENDAR DAYS -->
                    @foreach($calendarDays as $day)

                    @php
                    $dateKey = $day->format('Y-m-d');

                    $dayAssignments = $calendarAssignments->get($dateKey, collect());

                    $isCurrentMonth = $day->month === $currentMonth->month
                    && $day->year === $currentMonth->year;

                    $isToday = $day->isToday();
                    @endphp


                    <div class="calendar-day {{ $isCurrentMonth ? '' : 'other-month' }} {{ $dayAssignments->isEmpty() ? 'is-empty' : 'has-events' }} {{ $isToday ? 'is-today' : '' }}">

                        <div class="day-head">
                            <div class="day-number {{ $isToday ? 'today' : '' }}">
                                {{ $day->format('d') }}
                            </div>

                            <span class="day-name">
                                {{ $day->translatedFormat('l, d F') }}{{ $isToday ? ' · Hari ini' : '' }}
                            </span>
                        </div>


                        @forelse($dayAssignments as $assignment)

                        @php
                        $booking = $assignment->booking;

                        if ($assignment->status === 'completed') {
                        $eventClass = 'ev-completed';
                        } elseif ($assignment->status === 'accepted' && $assignment->admin_status === 'approved') {
                        $eventClass = 'ev-approved';
                        } elseif ($assignment->status === 'accepted' && $assignment->admin_status === 'rejected') {
                        $eventClass = 'ev-rejected';
                        } else {
                        $eventClass = 'ev-pending';
                        }
                        @endphp

                        <div class="booking-event {{ $eventClass }}">

                            <div class="event-time">
                                {{ substr($booking->booking_time, 0, 5) }}
                            </div>

                            <div class="event-treatment">
                                {{ $booking->treatment }}
                            </div>

                            <div class="event-customer">
                                {{ $booking->user->name ?? 'Customer' }}
                            </div>

                            @if($assignment->status === 'completed')

                            <span class="event-status completed">
                                Selesai
                            </span>

                            @elseif($assignment->status === 'accepted' && $assignment->admin_status === 'approved')

                            <span class="event-status approved">
                                Disetujui Admin
                            </span>

                            @elseif($assignment->status === 'accepted' && $assignment->admin_status === 'pending')

                            <span class="event-status pending">
                                Menunggu Persetujuan Admin
                            </span>

                            @elseif($assignment->status === 'accepted' && $assignment->admin_status === 'rejected')

                            <span class="event-status rejected">
                                Ditolak Admin
                            </span>

                            @endif


                            <!-- BOOKING DETAILS -->
                            <details class="booking-details">

                                <summary>Lihat Detail</summary>

                                <div class="details-content">

                                    <strong>Customer:</strong>
                                    {{ $booking->user->name ?? 'Customer' }}
                                    <br>

                                    <strong>Gender:</strong>
                                    {{ $booking->gender ?? '-' }}
                                    <br>

                                    <strong>Telepon:</strong>
                                    {{ $booking->phone ?? '-' }}
                                    <br>

                                    <strong>Treatment:</strong>
                                    {{ $booking->treatment }}
                                    <br>

                                    <strong>Tanggal:</strong>
                                    {{ \Carbon\Carbon::parse($booking->booking_date)->translatedFormat('d F Y') }}
                                    <br>

                                    <strong>Waktu:</strong>
                                    {{ substr($booking->booking_time, 0, 5) }} WIB
                                    <br>

                                    <strong>Lokasi:</strong>
                                    {{ $booking->place === 'home' ? 'Home Service' : 'Klinik' }}
                                    <br>

                                    @if($booking->place === 'home')

                                    <strong>Alamat:</strong>
                                    {{ $booking->address ?? '-' }}
                                    <br>

                                    @endif

                                    <strong>Pembayaran:</strong>
                                    {{ $booking->payment_method ?? '-' }}
                                    <br>

                                    <strong>Harga Treatment:</strong>
                                    Rp{{ number_format($booking->price ?? 0, 0, ',', '.') }}
                                    <br>

                                    <strong>Biaya Layanan:</strong>
                                    Rp{{ number_format($booking->service_fee ?? 0, 0, ',', '.') }}
                                    <br>

                                    <strong>Total:</strong>
                                    Rp{{ number_format($booking->total_price ?? 0, 0, ',', '.') }}
                                    <br>

                                    <strong>Catatan:</strong>
                                    {{ $booking->notes ?: '-' }}

                                </div>

                            </details>


                            <!-- COMPLETE BOOKING -->
                            @if($assignment->status === 'accepted' && $assignment->admin_status === 'approved')

                            <form
                                action="{{ route('therapist.assignment.complete', $assignment->id) }}"
                                method="POST"
                                onsubmit="return confirm('Apakah treatment ini sudah selesai?')">

                                @csrf

                                <button type="submit" class="btn-complete">
                                    Tandai Selesai
                                </button>

                            </form>

                            @elseif($assignment->status === 'accepted' && $assignment->admin_status === 'pending')

                            <span class="event-status pending">
                                Menunggu Persetujuan Admin
                            </span>

                            @elseif($assignment->status === 'accepted' && $assignment->admin_status === 'rejected')

                            <span class="event-status rejected">
                                Ditolak Admin
                            </span>

                            @elseif($assignment->status === 'completed')

                            <span class="already-completed">
                                ✓ Treatment Selesai
                            </span>

                            @endif
                        </div>

                        @empty

                        <span class="empty-day">-</span>

                        @endforelse

                    </div>

                    @endforeach

                </div>

                @if($calendarAssignments->flatten(1)->isEmpty())
                <div class="calendar-empty-note">
                    Belum ada jadwal pada bulan ini.
                </div>
                @endif
