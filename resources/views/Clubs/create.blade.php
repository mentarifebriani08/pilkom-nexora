<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Tambah Club</h1>
    @if (session('success'))</p>
        <p>{{ session('success')}}</p>
    @endif
    <form action="{{ route('club.store') }}" method= "POST">
        @csrf
        <label for="text">Nama</label>
        <input type="text" id="name" name="name" required>
        <button type="submit">Simpan</button>
</form>

</body>
</html>