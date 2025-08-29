<?php

use Illuminate\Database\Seeder;

class CocoonStageSeeder extends Seeder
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
                'butterflies_title'     => 'Zebra st1',
                'butterflies_image'     => 'assets/front/images/zebra_st1.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 1,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Zebra st2',
                'butterflies_image'     => 'assets/front/images/zebra_st2.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 1,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'Zebra st3',
                'butterflies_image'     => 'assets/front/images/zebra_st3.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 1,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],

            [
                'butterflies_title'     => 'emerald st1',
                'butterflies_image'     => 'assets/front/images/emerald-1.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 3,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'emerald st2',
                'butterflies_image'     => 'assets/front/images/emerald-2.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 3,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'emerald st3',
                'butterflies_image'     => 'assets/front/images/emerald-3.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 3,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],

            [
                'butterflies_title'     => 'blue_clipper st1',
                'butterflies_image'     => 'assets/front/images/blue_clipper_st1.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 4,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'blue_clipper st2',
                'butterflies_image'     => 'assets/front/images/blue_clipper_st2.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 4,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
            [
                'butterflies_title'     => 'blue_clipper st3',
                'butterflies_image'     => 'assets/front/images/blue_clipper_st3.png',
                'butterflies_type'      => 1,
                'sub_butterflies_type'  => 4,
                'created_at'            => '2016-12-06 06:56:01',
                'updated_at'            => '2016-12-06 06:56:01',
            ],
        ];
        DB::table('butterflies_types')->insert($data);
    }
}
