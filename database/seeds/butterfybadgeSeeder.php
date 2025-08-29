<?php

use Illuminate\Database\Seeder;

class butterfybadgeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [
                'butterflies_title'     => 'Ulysses',
                'butterflies_image'     => 'assets/front/images/btf1.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 0,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Zebra Longwing',
                'butterflies_image'     => 'assets/front/images/btf2.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 0,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Emerald Swallowtail',
                'butterflies_image'     => 'assets/front/images/btf3.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 0,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Blue Clippe',
                'butterflies_image'     => 'assets/front/images/btf4.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 0,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Monarch',
                'butterflies_image'     => 'assets/front/images/btf5.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 0,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ]
        ];
        DB::table('butterflies_types')->insert($data);
    }
}
