<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $report->title }} - Pengaduan</title>

    {{-- FONT INTER --}}
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

    @vite('resources/css/app.css')
</head>

<body class="bg-[#F5F5F5] font-[Inter]">

    {{-- HEADER --}}
    <header class="bg-[#043915] py-4 px-4 flex items-center gap-3">
        <a href="{{ url()->previous() }}" class="p-1">
            <img src="{{ asset('images/left-arrow-white.png') }}" alt="Kembali" class="w-6 h-6">
        </a>
        <h1 class="text-white text-xl font-bold">
            Pengaduan
        </h1>
    </header>

    <main class="px-4 py-6 space-y-5 max-w-2xl mx-auto">

        @php
            $status = $report->status ?? 'pending';
            $statusMap = [
                'pending'    => ['label' => 'Menunggu',  'bg' => '#FFFD8F', 'text' => '#B45309'],
                'resolved'   => ['label' => 'Selesai',   'bg' => '#026522', 'text' => '#FFFFFF'],
                'in_process' => ['label' => 'Diproses',  'bg' => '#00479F', 'text' => '#FFFFFF'],
            ];
            $current = $statusMap[$status] ?? $statusMap['pending'];
        @endphp

        {{-- CARD DETAIL LAPORAN --}}
        <section class="bg-white rounded-2xl border px-4 py-5">
            {{-- Judul + status --}}
            <div class="flex items-start justify-between gap-3">
                <div>
                    <h2 class="text-lg font-bold mb-1">
                        {{ $report->title }}
                    </h2>
                    <p class="text-xs text-gray-500">
                        Dibuat: {{ $report->created_at->format('d M Y Y H:i') }}
                    </p>
                    <p class="text-xs text-gray-500 mt-1">
                        Pelapor: {{ $report->user->name }}
                    </p>
                    @if ($report->category)
                        <p class="text-xs text-gray-500 mt-1">
                            Kategori: {{ $report->category }}
                        </p>
                    @endif
                </div>

                <span class="inline-block px-3 py-1 rounded-full text-xs font-semibold"
                      style="background-color: {{ $current['bg'] }}; color: {{ $current['text'] }};">
                    {{ $current['label'] }}
                </span>
            </div>

            {{-- Isi laporan --}}
            <p class="mt-4 text-sm leading-relaxed whitespace-pre-line">
                {{ $report->body }}
            </p>

            {{-- Foto laporan --}}
            <div class="mt-5">
                @if ($report->photo_path)
                    <img
                        src="{{ asset('storage/'.$report->photo_path) }}"
                        alt="Foto laporan"
                        class="w-full rounded-2xl object-cover max-h-80"
                    >
                @else
                    <div class="bg-gray-200 rounded-2xl h-48 flex items-center justify-center text-gray-700 font-semibold">
                        foto laporan
                    </div>
                @endif
            </div>
        </section>

        {{-- CARD KIRIM TANGGAPAN --}}
        <section class="bg-white rounded-2xl border px-4 py-5">
            <h2 class="text-lg font-bold mb-4">Kirim Tanggapan</h2>

            <form method="POST" action="{{ route('admin.reports.respond', $report) }}" class="space-y-4">
                @csrf

                {{-- Pesan --}}
                <div>
                    <label for="message" class="block text-sm font-semibold mb-1">Pesan</label>
                    <textarea id="message" name="message" rows="4"
                              class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#043915]"
                              required>{{ old('message') }}</textarea>
                </div>

                {{-- Ubah Status --}}
                <div>
                    <label for="status" class="block text-sm font-semibold mb-1">Ubah Status</label>
                    <select id="status" name="status"
                            class="w-full border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-[#043915]">
                        <option value="pending" {{ $report->status === 'pending' ? 'selected' : '' }}>Menunggu</option>
                        <option value="in_process" {{ $report->status === 'in_process' ? 'selected' : '' }}>Diproses</option>
                        <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Selesai</option>
                    </select>
                </div>

                {{-- Button --}}
                <button type="submit"
                        class="inline-flex items-center justify-center bg-[#043915] text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-[#065022] transition">
                    Kirim &amp; Simpan
                </button>
            </form>
        </section>

        {{-- CARD TANGGAPAN ADMIN --}}
        <section class="bg-white rounded-2xl border px-4 py-5">
            <h2 class="text-lg font-bold mb-3">Tanggapan Admin</h2>

            @forelse ($report->responses as $resp)
                <div class="border rounded-xl px-3 py-3 mb-3">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold">
                            {{ $resp->user->name }}
                        </p>
                        <p class="text-xs text-gray-500">
                            {{ $resp->created_at->format('d M Y H:i') }}
                        </p>
                    </div>
                    <p class="mt-2 text-sm whitespace-pre-line">
                        {{ $resp->message }}
                    </p>
                </div>
            @empty
                <div class="border rounded-xl px-3 py-3 text-sm text-gray-500">
                    belum ada tanggapan
                </div>
            @endforelse
        </section>

    </main>

</body>
</html>
