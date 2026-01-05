<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Antrian PWI Demo</title>
    <style>
        body { font-family: sans-serif; text-align: center; padding: 50px; }
        .current-number { font-size: 5em; font-weight: bold; color: #007bff; margin: 20px 0; }
        .card { border: 1px solid #ccc; padding: 20px; border-radius: 8px; max-width: 400px; margin: 0 auto; box-shadow: 2px 2px 10px rgba(0,0,0,0.1); }
    </style>
</head>
<body>

    @if (session('success'))
        <div style="color: green; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    <div class="card">
        <h2>Antrian Service Demo</h2>
        <hr>

        <h3>Current Number Being Served:</h3>
        <div class="current-number">
            {{ $currentAntrian->antrian_id ?? 'N/A' }}
        </div>

        <h3>Latest Number Taken:</h3>
        <p>Queue ID: **{{ $latestAntrian->antrian_id ?? '0' }}**</p>

        <form method="POST" action="{{ route('antrian.take') }}">
            @csrf
            <button type="submit" style="padding: 10px 20px; font-size: 1.2em; background-color: #28a745; color: white; border: none; border-radius: 5px; cursor: pointer; margin-top: 20px;">
                Take New Queue Number
            </button>
        </form>
    </div>

</body>
</html>
