<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;
class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
public function run(): void
    {
    Task::create([
        'title' => 'Finish Laravel Project',
        'category_id' => 1,
        'user_id' => 1,
        'status' => 'pending', // يجب أن تكون مطابقة تماماً لما في الـ Migration
        'description' => 'Working on the final exam requirements'
    ]);

    Task::create([
        'title' => 'Design Database Schema',
        'category_id' => 3,
        'user_id' => 2,
        'status' => 'completed', // مسموح بها أيضاً
        'description' => 'Completed the ER Diagram'
    ]);
    }
}
