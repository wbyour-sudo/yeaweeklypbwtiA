@extends('layouts.backend')

@section('content')
<div class="container">
    <h2>Data Mahasiswa</h2>

    @if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="/datamahasiswa/tambahdata" class="btn btn-success mb-2">Tambah Data</a>

    <table class="table align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Nim</th>
                <th>prodi</th>
                <th>Email</th>
                <th>No Hp</th>
                <th>Foto</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mahasiswas as $mhs)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $mhs->nama }}</td>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->prodi }}</td>
                <td>{{ $mhs->email }}</td>
                <td>{{ $mhs->no_hp }}</td>
                <td>
                    @if ($mhs->foto)
                        @if (Str::startsWith($mhs->foto, 'foto/'))
                            <img src="{{ asset('storage/' . $mhs->foto) }}" alt="Foto {{ $mhs->nama }}" width="70" class="img-thumbnail">
                        @else
                            <span class="text-muted">{{ $mhs->foto }}</span>
                        @endif
                    @else
                        <span class="text-muted">-</span>
                    @endif
                </td>
                <td>
                    <a href="/datamahasiswa/{{ $mhs->id }}/edit" class="btn btn-primary">Edit</a>
                    <form action="/datamahasiswa/{{ $mhs->id }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Yakin hapus data {{ $mhs->nama }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-primary">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection