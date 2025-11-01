<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

    public function run(): void
    {
        //
                $projects = [
            [
                'title' => 'E-commerce Laravel',
                'description' => 'Sebuah platform e-commerce yang dibangun dengan Laravel dan Vue.js.',
                'url' => 'https://github.com/contoh/ecommerce-laravel',
            ],
            [
                'title' => 'Sistem Manajemen Perpustakaan',
                'description' => 'Aplikasi web untuk mengelola perpustakaan dengan fitur peminjaman dan pengembalian buku.',
                'url' => 'https://github.com/contoh/library-management',
            ],
            [
                'title' => 'Aplikasi Catatan Sederhana',
                'description' => 'Aplikasi catatan sederhana dengan fitur CRUD (Create, Read, Update, Delete) menggunakan JavaScript dan PHP.',
                'url' => 'https://github.com/contoh/simple-notes-app',
            ],
            [
                'title' => 'Blog dengan Laravel',
                'description' => 'Sebuah blog yang dibangun dengan Laravel dengan fitur posting, kategori, dan komentar.',
                'url' => 'https://github.com/contoh/laravel-blog',
            ],
            [
                'title' => 'Aplikasi To-Do dengan React',
                'description' => 'Aplikasi to-do sederhana yang dibangun dengan React dan Laravel sebagai API.',
                'url' => 'https://github.com/contoh/react-todo-app',
            ],
        ];
        foreach ($projects as $project) {
            \App\Models\Project::create($project);
        }
    }
}
