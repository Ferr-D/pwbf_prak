@extends('template')

@section('content')
    <div class="bg-white shadow rounded p-4">
        <h2 class="text-center text-primary mb-4">Struktur Organisasi RSHP Universitas Airlangga</h2>
        <ol class="fs-5">
            <li>Dewan Pengawas</li>
            <li>Direksi Rumah Sakit
                <ul>
                    <li>Direktur</li>
                    <li>Wakil Direktur</li>
                </ul>
            </li>
            <li>Manager dan Unit Vertikal
                <ul>
                    <li>Manager Rumah Sakit</li>
                    <li>Unit yang Dipimpin oleh Wakil Direktur</li>
                </ul>
            </li>
        </ol>
        <p class="mt-4 text-secondary">
            Setiap bagian memiliki tanggung jawab dalam memastikan pelayanan kesehatan hewan berjalan dengan profesional,
            efektif, dan berorientasi pada kesejahteraan pasien serta peningkatan kualitas pendidikan di Fakultas Kedokteran Hewan Universitas Airlangga.
        </p>
    </div>
@endsection
