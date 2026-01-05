<!DOCTYPE html>
<html lang="en">
<head>
    <title>Panel Petugas Antrian</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { font-family: sans-serif; display: flex; gap: 20px; padding: 0; margin: 0; flex-direction: column; }
        .content { display: flex; gap: 20px; padding: 20px; }
        #main-panel { flex: 2; }
        #queue-list { flex: 1; border-left: 1px solid #ccc; padding-left: 20px; }
        .calling-number { font-size: 3em; font-weight: bold; color: #dc3545; }
        .waiting-item { padding: 5px; border-bottom: 1px dashed #eee; }
    </style>
</head>
<body>
    @include('components.header')

    <div class="content">
        <div id="main-panel">
            <h2>Antrian Saat Ini</h2>
            <div class="calling-number" id="current-calling-number">
                {{ $callingAntrian->nomor_antrian ?? '---' }}
            </div>

            @if (session('success'))
                <p style="color: green;">{{ session('success') }}</p>
            @endif

            <button id="callNextButton" style="padding: 15px 30px; font-size: 1.5em; background-color: #007bff; color: white; border: none; cursor: pointer;">
                Panggil Nomor Berikutnya (Enter)
            </button>
            <br><br>
            <form method="POST" action="{{ route('attendant.reset') }}">
                @csrf
                <button type="submit" onclick="return confirm('Apakah Anda yakin ingin mereset semua antrian hari ini?')" style="background-color: #ccc; border: none; padding: 10px;">
                    Reset Harian
                </button>
            </form>

            <p style="margin-top: 20px;">* Tekan tombol **Enter** atau **Spacebar** untuk memanggil nomor berikutnya (Simulasi Keyboard Event).</p>

            <h3>5 Nomor Terakhir Selesai</h3>
            <ul>
                @forelse ($doneList as $done)
                    <li>{{ $done->nomor_antrian }}</li>
                @empty
                    <li>Belum ada nomor selesai.</li>
                @endforelse
            </ul>
        </div>

        <div id="queue-list">
            <h2>Daftar Menunggu ({{ count($waitingList) }})</h2>
            @forelse ($waitingList as $antrian)
                <div class="waiting-item">
                    {{ $antrian->nomor_antrian }}
                </div>
            @empty
                <p>Tidak ada nomor antrian yang menunggu.</p>
            @endforelse
        </div>
    </div>

    <script>
        function speakAntrian(nomor) {
            if ('speechSynthesis' in window) {
                const synth = window.speechSynthesis;
                const nomorSuara = nomor.replace('A', 'A ');
                const utteranceText = `Nomor antrian ${nomorSuara}, silakan menuju loket Anda.`;
                const utterance = new SpeechSynthesisUtterance(utteranceText);
                utterance.lang = 'id-ID';
                synth.speak(utterance);
            } else {
                console.warn('TTS tidak didukung di browser ini.');
            }
        }

        async function callNext() {
            try {
                const response = await fetch("{{ route('attendant.call') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });

                const data = await response.json();

                if (data.success) {
                    document.getElementById('current-calling-number').textContent = data.nomor_antrian;
                    speakAntrian(data.nomor_antrian);
                    setTimeout(() => window.location.reload(), 2000);
                } else {
                    alert(data.message);
                }
            } catch (error) {
                console.error('Error memanggil nomor:', error);
            }
        }

        document.addEventListener('keydown', (event) => {
            if (event.keyCode === 13 || event.keyCode === 32) {
                event.preventDefault();
                callNext();
            }
        });

        document.getElementById('callNextButton').addEventListener('click', callNext);
    </script>
</body>
</html>
