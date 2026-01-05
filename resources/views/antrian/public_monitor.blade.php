<!DOCTYPE html>
<html lang="en">
<head>
    <title>Monitor Antrian Publik</title>
    <style>
        body { font-family: 'Arial', sans-serif; text-align: center; background-color: #1a1a1a; color: white; padding: 0; margin: 0; }
        .header-content { margin-bottom: 50px; padding-top: 30px; }
        .main-display { background-color: #dc3545; padding: 40px; border-radius: 10px; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); max-width: 600px; margin: 0 auto; }
        .calling-label { font-size: 2em; margin-bottom: 10px; }
        #current-number { font-size: 8em; font-weight: bold; }

        .recent-calls { margin-top: 50px; }
        .recent-calls h3 { color: #f8f9fa; border-bottom: 2px solid #333; padding-bottom: 10px; }
        #recent-list { list-style: none; padding: 0; display: flex; justify-content: center; gap: 20px; }
        #recent-list li { background-color: #333; padding: 10px 20px; border-radius: 5px; font-size: 1.5em; }
    </style>
</head>
<body>
    @include('components.header')

    <div class="header-content">
        <h1>SISTEM ANTRIAN DIGITAL PWI</h1>
        <p>Mohon menunggu giliran Anda dipanggil.</p>
    </div>

    <div class="main-display">
        <div class="calling-label">NOMOR ANTRIAN SAAT INI</div>
        <div id="current-number">
            {{ $callingAntrian->nomor_antrian ?? '---' }}
        </div>
    </div>

    <div class="recent-calls">
        <h3>NOMOR TERAKHIR DIPANGGIL</h3>
        <ul id="recent-list">
            @forelse ($recentDone as $done)
                <li>{{ $done->nomor_antrian }}</li>
            @empty
                <li>Belum ada antrian yang dipanggil.</li>
            @endforelse
        </ul>
    </div>

    <script>
        function updateQueueData() {
            fetch("{{ route('api.queue.data') }}")
                .then(response => response.json())
                .then(data => {
                    document.getElementById('current-number').textContent = data.calling_number;

                    const recentList = document.getElementById('recent-list');
                    recentList.innerHTML = '';

                    if (data.recent_done.length > 0) {
                        data.recent_done.forEach(item => {
                            const li = document.createElement('li');
                            li.textContent = item.nomor_antrian;
                            recentList.appendChild(li);
                        });
                    } else {
                        recentList.innerHTML = '<li>Belum ada antrian yang dipanggil.</li>';
                    }
                })
                .catch(error => console.error('Error fetching queue data:', error));
        }

        // Lakukan Polling setiap 3 detik
        setInterval(updateQueueData, 3000);

        // Panggil saat halaman pertama kali dimuat
        document.addEventListener('DOMContentLoaded', updateQueueData);
    </script>
</body>
</html>
