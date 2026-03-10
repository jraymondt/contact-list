<?php

namespace Database\Seeders;

use App\Models\Topic;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TopicSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        $seedTopics = [
            [
                'name' => 'general',
                'description' => 'General contact messages',
                'available' => true,
            ],
            [
                'id'=>100,
                'name'=>'website errors',
                'description' => 'Website errors',
                'available' => true,

            ],
            [
                'name' => 'Website oopsie',
                'description' => 'Website oopsie',
                'available' => false,

            ],
            [
                'name' => 'feedback',
                'description' => 'Client Feedback',
                'available' => true,
            ],
        ];

        foreach ($seedTopics as $seedTopic) {
            Topic::create($seedTopic);
        }

    }
}
