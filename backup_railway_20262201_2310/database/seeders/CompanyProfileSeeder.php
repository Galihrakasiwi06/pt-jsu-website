<?php

namespace Database\Seeders;

use App\Models\CompanyProfile;
use Illuminate\Database\Seeder;

class CompanyProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CompanyProfile::create([
            'company_name' => 'PT Jaya Satwa Unggul',
            'vision' => 'Menjadi perusahaan pakan ternak terdepan di Indonesia yang mengutamakan kualitas, inovasi, dan keberlanjutan untuk mendukung kesejahteraan peternak dan produktivitas ternak.',
            'mission' => 'Menyediakan pakan ternak berkualitas tinggi dengan harga terjangkau. Mengembangkan produk inovatif yang memenuhi kebutuhan nutrisi ternak. Memberikan pelayanan terbaik kepada pelanggan. Mendukung peternak lokal untuk meningkatkan produktivitas dan kesejahteraan.',
            'history' => 'PT Jaya Satwa Unggul didirikan dengan visi untuk memajukan industri peternakan di Indonesia. Berawal dari usaha kecil penyedia pakan ternak lokal, kami terus berkembang dan berinovasi untuk menghadirkan produk-produk berkualitas. Dengan pengalaman bertahun-tahun, kami telah melayani ribuan peternak di seluruh Indonesia dan terus berkomitmen untuk memberikan yang terbaik.',
            'address' => 'Kec Cicurug Desa Tenjolaya, Sukabumi, Jawa Barat',
            'phone' => '0812-3456-7890',
            'email' => 'info@jayasatwaunggul.com',
            'whatsapp' => '6281234567890',
        ]);
    }
}
