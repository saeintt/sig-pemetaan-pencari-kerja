@extends('layouts.app')

@section('title', 'Admin Panel - Edit Data')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2><i class="fas fa-shield-alt"></i> Admin Panel - Edit Data Pencari Kerja</h2>
        <a href="{{ route('home') }}" class="btn btn-secondary">Kembali ke Home</a>
    </div>
    
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif
    
    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped">
                    <thead class="table-dark">
                        <tr>
                            <th>Kecamatan</th>
                            <th>Pendidikan</th>
                            <th>Laki-laki</th>
                            <th>Perempuan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($data as $item)
                        <form method="POST" action="{{ route('admin.update') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $item->id }}">
                            <tr>
                                <td>{{ $item->district_name }}</td>
                                <td>{{ $item->education_level }}</td>
                                <td><input type="number" name="male_seekers" value="{{ $item->male_seekers }}" class="form-control form-control-sm" style="width: 100px;" required></td>
                                <td><input type="number" name="female_seekers" value="{{ $item->female_seekers }}" class="form-control form-control-sm" style="width: 100px;" required></td>
                                <td>{{ number_format($item->total_seekers, 0, ',', '.') }}</td>
                                <td><button type="submit" class="btn btn-sm btn-primary"><i class="fas fa-save"></i> Update</button></td>
                            </tr>
                        </form>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection