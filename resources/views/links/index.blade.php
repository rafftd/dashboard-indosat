<!DOCTYPE html>
<html>
<head>
    <title>Kumpulan Link</title>
</head>
<body>
    <h1>Dasbor Kumpulan Link</h1>

    {{-- Form Tambah Link --}}
    <form action="{{ route('links.store') }}" method="POST">
        @csrf
        <input type="text" name="title" placeholder="Judul Link" required>
        <input type="text" name="url" placeholder="URL" required>
        <input type="text" name="activity_number" placeholder="Nomor Kegiatan (opsional)">
        <button type="submit">Tambah Link</button>
    </form>

    <hr>

    {{-- Tampilkan semua link --}}
    <ul>
        @foreach($links as $link)
            <li>
                [{{ $link->activity_number ?? '-' }}] 
                <a href="{{ $link->url }}" target="_blank">{{ $link->title }}</a>
                <form action="{{ route('links.destroy', $link->id) }}" method="POST" style="display:inline;">
                    @csrf @method('DELETE')
                    <button type="submit">Hapus</button>
                </form>
            </li>
        @endforeach
    </ul>
</body>
</html>
