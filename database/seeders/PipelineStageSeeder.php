<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Pipeline;
use App\Models\Stage;


class PipelineStageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */

public function run()
{
    // 1 Create default Pipeline
    $defaultPipeline = Pipeline::create([
        'name' => 'Sales Pipeline',
        'is_default' => true,
    ]);

    // 2 Create Stages for default pipeline
    Stage::create([
        'pipeline_id' => $defaultPipeline->id,
        'name' => 'New',
        'order_index' => 1,
    ]);

    Stage::create([
        'pipeline_id' => $defaultPipeline->id,
        'name' => 'Contacted',
        'order_index' => 2,
    ]);

    Stage::create([
        'pipeline_id' => $defaultPipeline->id,
        'name' => 'Proposal Sent',
        'order_index' => 3,
    ]);

    // 3 Optional: additional pipelines
    $marketingPipeline = Pipeline::create([
        'name' => 'Marketing Pipeline',
        'is_default' => false,
    ]);

    Stage::create([
        'pipeline_id' => $marketingPipeline->id,
        'name' => 'Lead',
        'order_index' => 1,
    ]);

    Stage::create([
        'pipeline_id' => $marketingPipeline->id,
        'name' => 'Qualified',
        'order_index' => 2,
    ]);
}

}