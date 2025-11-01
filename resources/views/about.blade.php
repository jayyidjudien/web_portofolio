@extends('layouts.app')

@section('title', 'Tentang Saya')

@section('content')
     <section class="about">
        <h2>Tentang Saya</h2>

        <div class="profile">
            <h3>Data Diri</h3>
            <p><strong>Nama:</strong>Dr.Yazid Izzuddin S.kom M.Kom</p>
            <p><strong>Tempat, Tanggal Lahir:</strong> Tegal, 09 Maret 2001</p>
        </div>

        <div class="education">
            <h3>Pendidikan</h3>
            <ul>
                <li>MTs KHAS Kempek Cirebon</li>
                <li>MA KHAS Kempek Cirebon</li>
                <li>S1 Teknik Informatika UNSIQ</li>
                <li>S2 Institut Teknologi Bandung (ITB)</li>
                <li>S3 Universitas Gadjah Mada (UGM): </li>
            </ul>
        </div>

        <div class="experience">
            <h3>Pengalaman Kerja</h3>
            <ul>
                <li>Kepala tim IT Pondpest KHAS Cirebon</li>
                <li>Kepala tim IT PPTQ Baitul Abidin Darussalam Wonosobo</li>
                <li>BackEnd di PT. Telkom Indonesia</li>
                <li>BackEnd di PT. Indomarco Prismatama</li>
            </ul>
        </div>

        <div class="additional-info">
            <h3>Informasi Tambahan</h3>
            <p>Saya memiliki pengalaman dalam pengembangan backend dengan berbagai teknologi seperti PHP, Laravel, dan database MySQL/PostgreSQL.</p>
            <p>Saya juga memiliki kemampuan dalam pengembangan full-stack dengan JavaScript dan framework seperti React atau Vue.js.</p>
        </div>
    </section>
@endsection