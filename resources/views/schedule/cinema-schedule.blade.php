@extends('template.app')

@section('content')
    <div class="container my-5 card">
        <div class="card-body">

            <i class="fa-solid fa-location-dot me-3"></i>{{ $schedules[0]['cinema']['location'] }}
            <hr>
            @foreach ($schedules as $schedule)
                <div class="my-2">
                    <div class="d-flex">
                        <div style="width: 150px; height: 200px;">
                            <img src="{{ asset('storage/' . $schedule ['movie']['poster']) }}" alt="" class="w-100">
                        </div>
                        <div class="ms-5 mt-4">
                            <h5>{{ $schedule['movie']['title'] }}</h5>
                            <table>
                                <tr>
                                    <td><b class="text-secodary">Genre</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule ['movie']['genre'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secodary">Durasi</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule ['movie']['duration'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secodary">Sutradara</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule ['movie']['director'] }}</td>
                                </tr>
                                <tr>
                                    <td><b class="text-secodary">Rating Usia</b></td>
                                    <td class="px-3">:</td>
                                    <td>{{ $schedule ['movie']['age_rating'] }}+</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                    <div class="w-100 my-3">
                        <div class="d-flex justify-content-end">
                            <div>
                                <b>Rp. {{ number_format($schedule['price'], 0, ',', '.') }}</b>
                            </div>
                        </div>
                        <div class ="d-flex gap-3 ps-3 my-2">
                            @foreach (json_decode($schedule['hours']) as $index => $hours)
                                {{-- this: mengirim elemen html yg di klik ke JS nya --}}
                                <div class="btn btn-outline-secondary"
                                    onclick="selectedHour('{{ $schedule->id }}', '{{ $index }}', this)">
                                    {{ $hours }}</div>
                            @endforeach
                        </div>
                    </div>
                </div>
                <hr>
            @endforeach
        </div>
    </div>
    <div class="w-100 p-2 text-center fixed-bottom" id="wrapper-btn">
        <a href="" id="btn-ticket"><i class="fa-solid fa-ticket"></i> Beli Tiket</a>
    </div>
@endsection

@push('script')
    <script>
        let selectedHours = null;
        let selectedSchedule = null;
        let lastClickedElement = null;

        function selectedHour(scheduleId, hourId, el) {
            //memindahkan data dri parameter ke var luar
            selectedHours = hourId;
            selectedSchedule = scheduleId;

            //memberikan styling warna ke kotak jam (elemen yg di klik)
            if (lastClickedElement) {
                //kalau ada jam sebelumnya yg di pilih, jam sebelumnya di kembalikaan ke tanpa warna
                lastClickedElement.style.background = "";
                lastClickedElement.style.color = "";
                lastClickedElement.style.borderColor = "";
            }
            //beri warna elemen yg baru di klik
            el.style.background = "#112646"; //warna biru tua
            el.style.color = "white";
            el.style.borderColor = "#112646";
            //update lastClickedElement ke el baru
            lastClickedElement = el;

            let btnWrapper = document.querySelector("#wrapper-btn");
            let btnTicket = document.querySelector("#btn-ticket");

            btnWrapper.style.background = "#112646";
            btnTicket.style.color = "white";
            btnWrapper.style.borderColor = "#112646";

            //set route
            let url = "{{ route('schedules.show_seats', ['scheduleId' => ':scheduleId', 'hourId' => ':hour']) }}"
                .replace(':scheduleId', scheduleId)
                .replace(':hour', hourId);
            //replace -> mengganti :schedule dan :hour menjadi data yg sebenernya
            //isi href pada a beli tiket
            btnTicket.href = url;
        }
    </script>
@endpush
