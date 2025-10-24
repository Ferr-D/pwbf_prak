@extends('template')

@section('content')
<h2 class="fw-bold text-center text-primary mb-4">Layanan RSHP</h2>

<div class="card shadow-sm p-4">
    <p>RSHP menyediakan berbagai layanan kesehatan hewan:</p>
    <ul>
        <li>Poliklinik (Rawat Jalan)</li>
        <li>Rawat Inap</li>
        <li>Layanan Bedah Minor dan Mayor</li>
        <li>Pemeriksaan Laboratorium</li>
        <li>Pemeriksaan Radiologi dan Ultrasonografi</li>
    </ul>

    <h5 class="mt-4 text-primary">Jadwal Pelayanan</h5>
    <table class="table table-bordered mt-3 text-center">
        <thead class="table-info">
            <tr>
                <th>Hari</th>
                <th>Jam Pelayanan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Senin - Jumat</td>
                <td>08.00 - 20.00</td>
            </tr>
            <tr>
                <td>Sabtu</td>
                <td>08.00 - 14.00</td>
            </tr>
        </tbody>
    </table>
</div>
@endsection
