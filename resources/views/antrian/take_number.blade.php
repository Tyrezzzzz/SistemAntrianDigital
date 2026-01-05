<!DOCTYPE html>
<html lang="en">
<head>
    <title>Ambil Nomor Antrian</title>
</head>
<body style="text-align: center; font-family: sans-serif; padding: 0; margin: 0;">

    @include('components.header')

    <div style="padding-top: 50px;">
        <h1>Layanan Antrian</h1>
        <hr style="max-width: 400px;">

        @if (session('number'))
            <div style="color: green; border: 1px solid green; padding: 20px; max-width: 300px; margin: 20px auto;">
                Nomor Antrian Anda: <br>
                <h2 style="font-size: 3em; margin: 10px 0;">{{ session('number') }}</h2>
                <p>Mohon menunggu panggilan Anda.</p>
            </div>

            {{-- PERUBAHAN DI SINI: Mengganti link <a> dengan form POST --}}
            <form method="POST" action="{{ route('antrian.take') }}" style="display: inline-block;">
                @csrf
                <button type="submit"
                   style="display: inline-block; padding: 10px 20px; font-size: 1em; background-color: #28a745; color: white; border: none; border-radius: 5px; text-decoration: none; cursor: pointer; margin-top: 15px;">
                    Ambil Nomor Antrian Lagi (Untuk Customer Berikutnya)
                </button>
            </form>

        @else
            <form method="POST" action="{{ route('antrian.take') }}">
                @csrf
                <button type="submit" style="padding: 15px 30px; font-size: 1.5em; background-color: #007bff; color: white; border: none; border-radius: 5px; cursor: pointer;">
                    Ambil Nomor Antrian
                </button>
            </form>
        @endif
    </div>
</body>
</html>
