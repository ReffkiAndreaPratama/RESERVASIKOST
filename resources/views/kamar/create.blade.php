
<form action="{{ route('kamar.store') }}" method="POST">
    @csrf
    <input type="text" name="nama_kamar" placeholder="Nama Kamar">
    <input type="number" name="harga" placeholder="Harga Kamar">
    <button type="submit">Tambah Kamar</button>
</form>
